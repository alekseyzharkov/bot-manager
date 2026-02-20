<?php

namespace App\Networks\Twitter\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TwitterChannelResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'channel_id' => $this->resource->twitter_channel_id,
        ];
    }
}
