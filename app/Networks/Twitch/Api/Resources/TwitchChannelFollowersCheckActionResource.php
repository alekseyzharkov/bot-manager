<?php

namespace App\Networks\Twitch\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TwitchChannelFollowersCheckActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'twitch_channel_id' => $this->resource->promotable->twitch_channel_id,
        ];
    }
}
