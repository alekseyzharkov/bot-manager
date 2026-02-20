<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class AndroidWorkerJobsResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'jobs' => WorkerJobResource::collection($this->resource['jobs'] ?? []),
            'proxy' => new ProxyResource($this->resource['proxy']),
            'android_account' => new AndroidAccountResource($this->resource['androidAccount']),
        ];
    }
}
