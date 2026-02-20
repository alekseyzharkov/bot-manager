<?php

namespace App\Networks\Twitch\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TwitchChannelResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'channel_id' => $this->resource->twitch_channel_id,
        ];
    }
}
