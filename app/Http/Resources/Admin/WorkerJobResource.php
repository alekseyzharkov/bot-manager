<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class WorkerJobResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'job_id' => $this->resource->id,
            'action_type' => $this->resource->action_type,
            'action_comment' => $this->resource->action->comment,
            'account_id' => $this->resource->action->account->id,
            'proxy_category' => $this->resource->proxy_category->value,
            'browser_profile_id' => $this->resource->browser_profile_id,
            'status' => $this->resource->status->value,
            'created_at' => $this->resource->created_at->format('d/m/Y H:i:s'),
            'planned_at' => $this->resource->planned_at->format('d/m/Y H:i:s'),
            'started_at' => $this->resource->started_at?->format('d/m/Y H:i:s'),
            'updated_at' => $this->resource->updated_at->format('d/m/Y H:i:s'),
            'errors' => WorkerJobErrorResource::collection($this->resource->errors),
        ];
    }
}
