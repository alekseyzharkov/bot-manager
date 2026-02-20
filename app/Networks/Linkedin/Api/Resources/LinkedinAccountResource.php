<?php

namespace App\Networks\Linkedin\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LinkedinAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
        ];
    }
}
