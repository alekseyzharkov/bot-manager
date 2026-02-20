<?php

namespace App\Networks\Google\Api\Resources;

use App\Networks\Youtube\Api\Resources\YoutubeChannelResource;
use App\Networks\Youtube\Models\YoutubeChannel;
use Illuminate\Http\Resources\Json\JsonResource;

class GoogleAccountWarmupActionResource extends JsonResource
{
    public function toArray($request)
    {
        $result = [
            'id' => $this->resource->id,
            'should_open_url' => $this->resource->should_open_url,
            'should_search_google' => $this->resource->should_search_google,
            'should_search_youtube' => $this->resource->should_search_youtube,
            'should_open_youtube_channel' => $this->resource->should_open_youtube_channel,
        ];

        if ($this->resource->should_unsubscribe) {
            $result = array_merge($result, [
                'should_unsubscribe' => $this->resource->should_unsubscribe,
                'should_unsubscribe_channels' => YoutubeChannelResource::collection(
                    YoutubeChannel::find($this->resource->should_unsubscribe_channels)
                ),
            ]);
        }

        return $result;
    }
}
