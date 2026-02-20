<?php

namespace App\Managers;

use App\Enums\ActionType;
use App\Enums\ProxyCategory;
use App\Enums\WorkerJobStatus;
use App\Enums\WorkerRoles;
use App\Events\WorkerJobsCanceled;
use App\Managers\Actions\ActionTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\AndroidAccount;
use App\Models\BrowserProfile;
use App\Models\Proxy;
use App\Models\Setting;
use App\Models\Thread;
use App\Models\WorkerJob;
use App\Reporters\WorkerJobQueueReporter;
use App\Reporters\WorkerJobsReporter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WorkerJobsManager extends WorkerJobManager
{
    private const OLD_JOBS_PRIORITY_DAYS_MULTIPLIER = 1;

    public function create(
        AbstractAction $action,
        Carbon $plannedAt,
        int $priority,
        ProxyCategory $proxyCategory,
        WorkerJobStatus $status = WorkerJobStatus::new,
        ?BrowserProfile $browserProfile = null,
        ?AndroidAccount $androidAccount = null,
    ): WorkerJob {
        $workerJob = new WorkerJob();
        $workerJob->planned_at = $plannedAt;
        $workerJob->priority = $priority;
        $workerJob->proxy_category = $proxyCategory;
        $workerJob->browser_profile_id = $browserProfile?->id;
        $workerJob->android_account_id = $androidAccount?->id;
        $workerJob->status = $status;
        $workerJob->action()->associate($action);
        $workerJob->save();

        return $workerJob;
    }

    public function getAvailableJobs(
        Proxy $executionProxy,
        string $groupByColumnName,
        ?string $roles = null,
    ): Collection {
        $proxyCategory = $executionProxy->category;
        $limit = $executionProxy->max_threads;

        return app(WorkerJobQueueReporter::class)
            ->statuses([WorkerJobStatus::new])
            ->actionTypes($this->actionTypes($roles))
            ->proxyCategory($proxyCategory)
            ->withoutProfileIds($this->busyProfileIds($groupByColumnName))
            ->withoutAndroidAccountIds($this->busyAndroidAccountIds($groupByColumnName))
            ->builder()
            ->whereNotNull($groupByColumnName)
            ->orderByDesc(DB::raw('(DATEDIFF(NOW(), planned_at) * '
                . self::OLD_JOBS_PRIORITY_DAYS_MULTIPLIER
                . ') + priority'))
            ->limit(Setting::get('MAX_JOBS_PER_REQUEST'))
            ->get()
            ->groupBy($groupByColumnName)
            ->take($limit);
    }

    public function getWorkerJobsForAccount(AbstractAccount $account): SupportCollection
    {
        return app(WorkerJobsReporter::class)
            ->statuses(WorkerJobStatus::open())
            ->actionAccount($account)
            ->builder()
            ->chunkMap(function ($workerJob) {
                return [
                    'worker_job_id' => $workerJob->id,
                    'action_type' => $workerJob->action_type->value,
                ];
            }, 100)
            ->groupBy('action_type');
    }

    public function purge(): void
    {
        $lastTime = now()->subMinutes(Setting::get('JOB_TTL_MINUTES'));
        WorkerJob::query()
            ->whereHas('thread')
            ->where('started_at', '<', $lastTime)
            ->eachById(function (WorkerJob $job) {
                app(WorkerJobManager::class)->setWorkerJob($job)->refresh();
            });
    }

    public function allowedActionTypes(): array
    {
        return app(WorkerJobQueueReporter::class)
            ->recentJobsByAction()
            ->filter(function ($action) {
                return app(ActionTypeManager::class)
                    ->setActionType($action['action_type'])
                    ->allow(
                        $action['new_count'],
                        $action['in_processing_count'],
                        $action['last_updated_at']
                    );
            })
            ->pluck('action_type')
            ->toArray();
    }

    public function removeWorkerJobsForAccount(AbstractAccount $account): void
    {
        $this->getWorkerJobsForAccount($account)
            ->each(function (SupportCollection $items, string $actionType) {
                app(ActionTypeManager::class)
                    ->setActionType(
                        ActionType::from($actionType)
                    )
                    ->cancelWorkerJobs(
                        $items->pluck('worker_job_id')->toArray()
                    );
            });
    }

    public function cancelMany(array $workerJobIds): void
    {
        $this->setStatusMany($workerJobIds, WorkerJobStatus::canceled);
        app(ThreadsManager::class)->removeThreadsForWorkerJobs($workerJobIds);

        event(new WorkerJobsCanceled($workerJobIds));
    }

    public function pauseMany(array $workerJobs): void
    {
        $this->setStatusMany($workerJobs, WorkerJobStatus::paused);
        app(ThreadsManager::class)->removeThreadsForWorkerJobs($workerJobs);
    }

    public function unPauseMany(array $workerJobIds): void
    {
        $this->setStatusMany($workerJobIds, WorkerJobStatus::new);
    }

    private function setStatusMany(array $workerJobIds, WorkerJobStatus $status): void
    {
        WorkerJob::whereIn('id', $workerJobIds)->update([
            'status' => $status,
        ]);
    }

    private function actionTypes(?string $roles = null): array
    {
        $roleActionTypes = $this
            ->readRolesToCollection($roles)
            ->map(function ($roleName) {
                return WorkerRoles::tryFrom($roleName)?->actionTypes();
            })
            ->flatten()
            ->filter()
            ->all();

        $allowedActionTypes = $this->allowedActionTypes();

        return array_uintersect($roleActionTypes, $allowedActionTypes, function ($a, $b) {
            return strcmp($a->value ?? '', $b->value ?? '');
        });
    }

    private function readRolesToCollection(?string $roles = null): SupportCollection
    {
        return $roles ? Str::of(Str::remove(' ', $roles))->explode(',') : WorkerRoles::activeRoles();
    }

    private function busyProfileIds(string $businessColumnName): array
    {
        return ($businessColumnName == 'browser_profile_id')
            ? Thread::query()->pluck($businessColumnName)->unique()->filter()->toArray()
            : [];
    }

    private function busyAndroidAccountIds(string $businessColumnName): array
    {
        return ($businessColumnName == 'android_account_id')
            ? Thread::query()->pluck($businessColumnName)->unique()->filter()->toArray()
            : [];
    }
}
