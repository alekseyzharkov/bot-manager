<?php

namespace App\Managers\Abstracts;

use App\Managers\Contracts\ActionTypeContract;
use App\Managers\WorkerJobManager;
use App\Managers\WorkerJobsManager;
use App\Models\AbstractAction;
use App\Models\WorkerJob;
use App\Models\WorkerJobError;
use App\Reporters\ActionReporter;
use Carbon\Carbon;
use Illuminate\Support\Collection;

abstract class AbstractActionTypeManager extends AbstractWorkerJobManager implements ActionTypeContract
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 1;

    public function allow(int $newJobsCount, int $inProcessJobsCount, Carbon $lastUpdatedAt): bool
    {
        return $inProcessJobsCount < static::MAX_CONCURRENT_JOBS_QUANTITY;
    }

    public function cancelWorkerJobs(array $workerJobIds): void
    {
        app(WorkerJobsManager::class)->cancelMany($workerJobIds);
    }

    public function handleError(WorkerJobError $error, ?array $options = null): void
    {
        app(static::ERROR_HANDLE_MANAGER, ['error' => $error, 'options' => $options])->handleError();
    }

    public function accountPromotableWorkerJobsIds(AbstractAction $action, int $promotableId): ?Collection
    {
        return null;
    }

    public function setUnsubscribe(AbstractAction $action): AbstractAction
    {
        $unsubscribeChannelIds = app(ActionReporter::class, ['action' => app(static::UNSUBSCRIBE_ACTION_CLASS)])
            ->account($action->account)
            ->withWorkerJobsCompletedBeforeDate(now()->subDays(static::UNSUBSCRIBE_CHANNEL_AFTER_DAYS))
            ->limit(static::UNSUBSCRIBE_CHANNELS_COUNT)
            ->promotableIds();

        if ($unsubscribeChannelIds->isNotEmpty()) {
            $action->should_unsubscribe = true;
            $action->should_unsubscribe_channels = $unsubscribeChannelIds->all();
        }

        return $action;
    }

    protected function workerJobComplete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(WorkerJobManager::class)
            ->setWorkerJob($workerJob)
            ->complete(data_get($options, 'job_execution_time_seconds'));
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return now();
    }

    protected function workerJobPriority(AbstractAction $action): int
    {
        return $action->getType()->priority();
    }

    protected function baseAccountPromotableWorkerJobsIds(AbstractAction $action, int $promotableId): ?Collection
    {
        return app(ActionReporter::class, ['action' => app(static::UNSUBSCRIBE_ACTION_CLASS)])
            ->account($action->account)
            ->promotable(app(static::UNSUBSCRIBE_PROMOTABLE_CLASS)::find($promotableId))
            ->workerJobIds();
    }
}
