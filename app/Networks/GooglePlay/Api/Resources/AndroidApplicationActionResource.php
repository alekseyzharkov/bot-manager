<?php

namespace App\Networks\GooglePlay\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AndroidApplicationActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'should_install' => $this->resource->should_install,
            'android_application_name' => $this->resource->androidAccountApplication->androidApplication->name,
        ];
    }
}
