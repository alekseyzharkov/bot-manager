<?php

namespace App\Networks\Twitter\Api\Resources;

use App\Networks\Twitter\Models\TwitterChannel;
use Illuminate\Http\Resources\Json\JsonResource;

class TwitterAccountWarmupActionResource extends JsonResource
{
    public function toArray($request)
    {
        $result = [
            'id' => $this->resource->id,
        ];

        if ($this->resource->should_unsubscribe) {
            $result = array_merge($result, [
                'should_unsubscribe' => $this->resource->should_unsubscribe,
                'should_unsubscribe_channels' => TwitterChannelResource::collection(
                    TwitterChannel::find($this->resource->should_unsubscribe_channels)
                ),
            ]);
        }

        return $result;
    }
}
