<?php

namespace App\Networks\Kick\Api\Resources;

use App\Http\Resources\Api\CommentResource;
use App\Networks\Kick\Models\KickChannel;
use Illuminate\Http\Resources\Json\JsonResource;

class KickActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;
        $kickChannelId = $promotable->kick_clip_id
            ? $promotable->kickChannel->kick_channel_id
            : $promotable->kick_channel_id;

        $result = [
            'id' => $this->resource->id,
            'should_subscribe' => $this->resource->should_subscribe,
            'should_comment' => $this->resource->should_comment,
            'should_watch_seconds' => $this->resource->should_watch_seconds,
            'should_like_quantity' => $this->resource->should_like_quantity,
            'should_like' => $this->resource->should_like,
            'should_change_nickname' => $this->resource?->nickname?->nickname,
            'kick_channel_id' => $kickChannelId,
            'kick_clip_id' => $promotable->kick_clip_id,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'comment' => new CommentResource($this->resource->comment),
            'order_url' => $order->url,
        ];

        if ($this->resource->should_unsubscribe) {
            $result = array_merge($result, [
                'should_unsubscribe' => $this->resource->should_unsubscribe,
                'should_unsubscribe_channels' => KickChannelResource::collection(
                    KickChannel::find($this->resource->should_unsubscribe_channels)
                ),
            ]);
        }

        return $result;
    }
}
