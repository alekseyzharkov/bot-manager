<?php

namespace App\Networks\Twitter\Api\Resources;

use App\Http\Resources\Api\CommentResource;
use App\Networks\Twitter\Models\TwitterChannel;
use Illuminate\Http\Resources\Json\JsonResource;

class TwitterActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;

        $result = [
            'id' => $this->resource->id,
            'should_follow' => $this->resource->should_follow,
            'should_retweet' => $this->resource->should_retweet,
            'should_like' => $this->resource->should_like,
            'should_bookmark' => $this->resource->should_bookmark,
            'should_listen_minutes' => $this->resource->should_listen_minutes,
            'should_comment' => $this->resource->should_comment,
            'comment' => new CommentResource($this->resource->comment),
            'twitter_channel_id' => $promotable->twitter_channel_id,
            'twitter_tweet_id' => $promotable->twitter_tweet_id,
            'twitter_space_id' => $promotable->twitter_space_id,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'order_url' => $order->url,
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
