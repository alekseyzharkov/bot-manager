<?php

namespace App\Networks\Twitch\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TwitterChannelFollowersCheckActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'twitter_channel_id' => $this->resource->promotable->twitter_channel_id,
        ];
    }
}
