<?php

namespace App\Networks\Youtube\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class YoutubeChannelResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'channel_id' => $this->resource->youtube_channel_id,
            'custom_url' => $this->resource->custom_url,
        ];
    }
}
