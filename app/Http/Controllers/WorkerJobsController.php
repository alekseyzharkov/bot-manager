<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnsubscribeAccountRequest;
use App\Http\Requests\WorkerJobSetShadowStatusRequest;
use App\Http\Resources\Api\FailureResource;
use App\Http\Resources\Api\ProfileWorkerJobsResource;
use App\Http\Resources\Api\SuccessResource;
use App\Http\Resources\Api\WorkerJobCheckStatusResource;
use App\Managers\Actions\ActionTypeManager;
use App\Managers\Proxies\ProxiesManager;
use App\Managers\ServiceManager;
use App\Managers\WorkerJobManager;
use App\Managers\WorkerJobsManager;
use App\Models\Proxy;
use App\Models\WorkerJob;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkerJobsController extends AbstractJobsController
{
    protected const MAX_JOBS_SETTING_NAME = 'MAX_JOBS_PER_PROFILE';
    protected const JOBS_GROUPING_RELATION_NAME = 'browserProfile';
    protected const JOBS_GROUPING_COLUMN_NAME = 'browser_profile_id';

    public function getById(Request $request, int $workerJobId)
    {
        $job = WorkerJob::find($workerJobId);
        if (!$job) {
            return response('job not found', 404);
        }

        $job->jobs = [$job];
        $job->proxy = app(ProxiesManager::class)->randomActiveProxyByCategory($job->proxy_category);

        return ProfileWorkerJobsResource::collection([$job]);
    }

    public function checkStatus(Request $request, int $workerJobId): WorkerJobCheckStatusResource
    {
        $workerJob = WorkerJob::find($workerJobId);
        if (!$workerJob) {
            return $this->checkStatusResponse(false);
        }

        $action = $workerJob->action;
        $order = $action->orders()->first();

        /** @var bool $checkResult */
        $checkResult = app(ServiceManager::class)
            ->setService($order->service)
            ->serviceTypeManager()
            ->check($workerJob);

        return $this->checkStatusResponse($checkResult);
    }

    public function setShadowStatus(WorkerJobSetShadowStatusRequest $request): JsonResource
    {
        $job = WorkerJob::find($request->get('job_id'));
        if (!$job) {
            return new FailureResource([]);
        }

        app(WorkerJobManager::class)->setWorkerJob($job)->shadow();

        return new SuccessResource([]);
    }

    public function unsubscribeAccountFromPromotable(
        UnsubscribeAccountRequest $request,
        int $workerJobId
    ): SuccessResource|FailureResource {
        $workerJob = WorkerJob::find($workerJobId);
        if (!$workerJob) {
            return new FailureResource([]);
        }

        $workerJobIds = app(ActionTypeManager::class)
            ->setActionType($workerJob->action_type)
            ->accountPromotableWorkerJobsIds($workerJob->action, $request->input('promotable_id'));

        if ($workerJobIds->isNotEmpty()) {
            app(WorkerJobsManager::class)->cancelMany($workerJobIds->all());
        }

        return new SuccessResource([]);
    }

    protected function resultJobsResource(Collection $groupedJobsCollection, Proxy $executionProxy): JsonResource
    {
        return ProfileWorkerJobsResource::collection($this->resultJobs($groupedJobsCollection, $executionProxy));
    }

    private function checkStatusResponse(bool $checkStatus): WorkerJobCheckStatusResource
    {
        return new WorkerJobCheckStatusResource([
            'active' => $checkStatus,
        ]);
    }
}
