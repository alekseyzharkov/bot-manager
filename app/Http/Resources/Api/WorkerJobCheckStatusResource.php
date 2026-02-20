<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkerJobCheckStatusResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'active' => $this->resource['active'],
        ];
    }
}
