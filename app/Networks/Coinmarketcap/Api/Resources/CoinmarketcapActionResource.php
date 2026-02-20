<?php

namespace App\Networks\Coinmarketcap\Api\Resources;

use App\Http\Resources\Api\CommentResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CoinmarketcapActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;

        return [
            'id' => $this->resource->id,
            'currency_name' => $promotable->name,
            'post_id' => $promotable->coinmarketcap_post_id,
            'profile_id' => $promotable->coinmarketcap_profile_id,
            'should_add_to_watchlist' => $this->resource->should_add_to_watchlist,
            'should_follow' => $this->resource->should_follow,
            'should_like' => $this->resource->should_like,
            'should_repost' => $this->resource->should_repost,
            'should_comment' => $this->resource->should_comment,
            'should_vote_positive' => $this->resource->should_vote_positive,
            'should_vote_negative' => $this->resource->should_vote_negative,
            'comment' => new CommentResource($this->resource->comment),
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'order_url' => $order->url,
        ];
    }
}
