<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkerJobWaitResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'wait' => $this->resource['wait'],
            'message' => $this->resource['message'],
        ];
    }
}
