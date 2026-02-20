<?php

namespace App\Networks\Google\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GoogleAccountPrewarmupActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'should_open_url' => $this->resource->should_open_url,
            'should_search_google' => $this->resource->should_search_google,
            'should_search_youtube' => $this->resource->should_search_youtube,
            'should_open_youtube_channel' => $this->resource->should_open_youtube_channel,
        ];
    }
}
