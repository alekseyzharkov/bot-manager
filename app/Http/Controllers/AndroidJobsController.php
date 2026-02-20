<?php

namespace App\Http\Controllers;

use App\Http\Resources\Api\AndroidWorkerJobsResource;
use App\Models\Proxy;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

class AndroidJobsController extends AbstractJobsController
{
    protected const MAX_JOBS_SETTING_NAME = 'MAX_JOBS_PER_ANDROID';
    protected const JOBS_GROUPING_RELATION_NAME = 'androidAccount';
    protected const JOBS_GROUPING_COLUMN_NAME = 'android_account_id';

    protected function resultJobsResource(Collection $groupedJobsCollection, Proxy $executionProxy): JsonResource
    {
        return AndroidWorkerJobsResource::collection($this->resultJobs($groupedJobsCollection, $executionProxy));
    }
}
