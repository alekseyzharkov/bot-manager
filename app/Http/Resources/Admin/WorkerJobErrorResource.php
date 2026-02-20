<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkerJobErrorResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'error_message' => $this->resource->error_message,
            'created_at' => $this->resource->created_at->format('d/m/Y H:i:s'),
        ];
    }
}
