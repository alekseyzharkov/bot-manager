<?php

namespace App\Http\Controllers;

use App\Enums\ProxyCategory;
use App\Enums\WaitResponse;
use App\Exceptions\Handler;
use App\Http\Requests\WorkerJobBackToNewStatusRequest;
use App\Http\Requests\WorkerJobCompleteRequest;
use App\Http\Requests\WorkerJobNextRequest;
use App\Http\Resources\Api\SuccessResource;
use App\Http\Resources\Api\WorkerJobWaitResource;
use App\Jobs\ResetProxyIpJob;
use App\Managers\Actions\ActionTypeManager;
use App\Managers\OrderManager;
use App\Managers\Proxies\ProxiesManager;
use App\Managers\RedisMutex;
use App\Managers\ThreadsManager;
use App\Managers\WorkerJobErrorsManager;
use App\Managers\WorkerJobManager;
use App\Managers\WorkerJobsManager;
use App\Models\Proxy;
use App\Models\Setting;
use App\Models\WorkerJob;
use Exception;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Resources\Json\JsonResource;

abstract class AbstractJobsController extends Controller
{
    public const UTC_TIME_TO_STOP_JOBS = '18:00';
    public const UTC_TIME_TO_START_JOBS = '4:00';

    abstract protected function resultJobsResource(
        EloquentCollection $groupedJobsCollection,
        Proxy $executionProxy
    ): JsonResource;

    public function next(WorkerJobNextRequest $request): JsonResource
    {
        return app(RedisMutex::class, [
            'releaseAfterInSeconds' => 30,
            'blockTimeInSeconds' => 15,
        ])->synchronized(
            'get-next-job',
            function () use ($request): JsonResource {
                $executionProxy = $this->getProxy($request->get('proxy_category'));
                if (!$executionProxy) {
                    return new WorkerJobWaitResource($this->generateResponse(
                        WaitResponse::noFreeProxy
                    ));
                }

                try {
                    $jobsCollection = $this->getJobs($executionProxy, $request->get('roles'));
                } catch (Exception $exception) {
                    app(Handler::class)->report($exception);
                    return new WorkerJobWaitResource($this->generateResponse(
                        WaitResponse::serverException
                    ));
                }

                if ($jobsCollection->isEmpty()) {
                    return new WorkerJobWaitResource($this->generateResponse(
                        WaitResponse::noJobs
                    ));
                }

                ResetProxyIpJob::dispatch($executionProxy);

                return $this->resultJobsResource($jobsCollection, $executionProxy);
            }
        );
    }

    public function complete(WorkerJobCompleteRequest $request): JsonResource
    {
        /** @var WorkerJob $workerJob */
        $workerJob = WorkerJob::find($request->get('worker_job_id'));
        if (!$workerJob?->isCompletable()) {
            return new SuccessResource([]);
        }

        app(ActionTypeManager::class)
            ->setActionType($workerJob->action_type)
            ->complete(
                $workerJob,
                $request->get('options')
            );

        $startCount = data_get($request->get('options'), 'order_start_count');
        if ($startCount) {
            $order = $workerJob->action->orders->first();
            app(OrderManager::class)
                ->setOrder($order)
                ->saveStartCount($startCount);
        }

        return new SuccessResource([]);
    }

    public function setNewStatus(WorkerJobBackToNewStatusRequest $request): JsonResource
    {
        $job = WorkerJob::find($request->get('job_id'));
        if (!$job) {
            return new SuccessResource([]);
        }

        if ($errorMessage = $request->get('error_message')) {
            app(WorkerJobErrorsManager::class)->newError(
                $job,
                $errorMessage,
                $request->get('job_execution_time_seconds'),
                $request->get('options')
            );
        }

        app(WorkerJobManager::class)->setWorkerJob($job->refresh())->refresh();

        return new SuccessResource([]);
    }

    protected function getJobs(Proxy $proxy, ?string $roles = null): EloquentCollection
    {
        return app(WorkerJobsManager::class)
            ->getAvailableJobs(
                executionProxy: $proxy,
                groupByColumnName: static::JOBS_GROUPING_COLUMN_NAME,
                roles: $roles,
            );
    }

    protected function getProxy(?string $requestProxyCategory): ?Proxy
    {
        return app(ProxiesManager::class)
            ->getFreeProxy(
                ProxyCategory::tryFrom($requestProxyCategory)
            );
    }

    protected function resultJobs($groupedJobsCollection, $proxy)
    {
        $resultJobs = collect();
        foreach ($groupedJobsCollection as $workerJobs) {
            $workerJobs->sortBy([
                ['priority', 'desc'],
                ['planned_at', 'asc'],
            ]);
            $workerJobs = $workerJobs->take(Setting::get(static::MAX_JOBS_SETTING_NAME));

            $resultJob = $workerJobs->first();
            foreach ($workerJobs as $workerJob) {
                app(WorkerJobManager::class)->setWorkerJob($workerJob)->setInProcess();
                app(ThreadsManager::class)->createNewThread($workerJob, $proxy);
            }

            $resultJob->jobs = $workerJobs;
            $resultJob->proxy = $proxy;
            $resultJob = $resultJob->only([
                'proxy', 'jobs', static::JOBS_GROUPING_RELATION_NAME,
            ]);
            $resultJobs->push($resultJob);
        }

        return $resultJobs;
    }

    private function generateResponse(WaitResponse $waitResponse): array
    {
        return [
            'wait' => $waitResponse->waitMinutes(),
            'message' => $waitResponse->value,
        ];
    }
}
