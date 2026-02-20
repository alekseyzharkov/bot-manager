<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfileWorkerJobsResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'jobs' => WorkerJobResource::collection($this->resource['jobs'] ?? []),
            'proxy' => new ProxyResource($this->resource['proxy']),
            'browser_profile' => new BrowserProfileResource($this->resource['browserProfile']),
        ];
    }
}
