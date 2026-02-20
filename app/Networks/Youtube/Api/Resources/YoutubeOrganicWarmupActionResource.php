<?php

namespace App\Networks\Youtube\Api\Resources;

use App\Networks\Youtube\Managers\Actions\YoutubeOrganicWarmupManager;
use App\Networks\Youtube\Models\YoutubeChannel;
use Illuminate\Http\Resources\Json\JsonResource;

class YoutubeOrganicWarmupActionResource extends JsonResource
{
    public function toArray($request)
    {
        $result = [
            'id' => $this->resource->id,
            'youtube_channels' => YoutubeChannelResource::collection(
                app(YoutubeOrganicWarmupManager::class)->randomizeYoutubeChannels(
                    $this->resource->youtubeChannels
                )
            ),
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
