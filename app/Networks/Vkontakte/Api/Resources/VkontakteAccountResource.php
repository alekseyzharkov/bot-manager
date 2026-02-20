<?php

namespace App\Networks\Vkontakte\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VkontakteAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'phone_number' => $this->resource->phone_number,
            'password' => $this->resource->password,
            'auth_code' => $this->resource->auth_code,
        ];
    }
}
