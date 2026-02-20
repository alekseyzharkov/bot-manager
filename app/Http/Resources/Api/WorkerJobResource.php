<?php

namespace App\Http\Resources\Api;

use App\Enums\ActionType;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkerJobResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'job_id' => $this->resource->id,
            'action_type' => $this->resource->action_type,
            'action' => $this->action(),
        ];
    }

    public function action(): JsonResource
    {
        return app(
            $this->actionType()->resource(),
            ['resource' => $this->resource->action]
        );
    }

    private function actionType(): ActionType
    {
        return $this->resource->action_type;
    }
}
