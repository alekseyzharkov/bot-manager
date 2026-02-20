<?php

namespace App\Networks\Twitch\Api\Resources;

use App\Http\Resources\Api\CommentResource;
use App\Networks\Twitch\Models\TwitchChannel;
use Illuminate\Http\Resources\Json\JsonResource;

class TwitchActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;
        $twitchChannelId = $promotable->twitchChannel->twitch_channel_id ?? $promotable->twitch_channel_id;

        $result = [
            'id' => $this->resource->id,
            'should_subscribe' => $this->resource->should_subscribe,
            'should_comment' => $this->resource->should_comment,
            'comment' => new CommentResource($this->resource->comment),
            'twitch_channel_id' => $twitchChannelId,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'order_url' => $order->url,
        ];

        if ($this->resource->should_unsubscribe) {
            $result = array_merge($result, [
                'should_unsubscribe' => $this->resource->should_unsubscribe,
                'should_unsubscribe_channels' => TwitchChannelResource::collection(
                    TwitchChannel::find($this->resource->should_unsubscribe_channels)
                ),
            ]);
        }

        return $result;
    }
}
