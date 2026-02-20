<?php

namespace App\Networks\Trustpilot\Api\Resources;

use App\Http\Resources\Api\EmailResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TrustpilotAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'display_name' => $this->resource->display_name,
            'country_code' => $this->resource->country_code,
            'email' => new EmailResource($this->resource->email),
        ];
    }
}
