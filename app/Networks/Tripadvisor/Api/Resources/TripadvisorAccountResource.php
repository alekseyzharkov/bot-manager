<?php

namespace App\Networks\Tripadvisor\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TripadvisorAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
        ];
    }
}
