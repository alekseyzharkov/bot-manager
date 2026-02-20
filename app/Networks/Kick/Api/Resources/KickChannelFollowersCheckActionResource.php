<?php

namespace App\Networks\Kick\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KickChannelFollowersCheckActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'kick_channel_id' => $this->resource->promotable->kick_channel_id,
        ];
    }
}
