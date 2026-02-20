<?php

namespace App\Networks\Kick\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class KickChannelResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'channel_id' => $this->resource->kick_channel_id,
        ];
    }
}
