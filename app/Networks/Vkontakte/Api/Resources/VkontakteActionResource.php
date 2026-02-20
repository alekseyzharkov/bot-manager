<?php

namespace App\Networks\Vkontakte\Api\Resources;

use App\Http\Resources\Api\CommentResource;
use Illuminate\Http\Resources\Json\JsonResource;

class VkontakteActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;

        return [
            'id' => $this->resource->id,
            'vkontakte_profile_name' => $promotable->vkontakte_profile_name
                ?? $promotable->vkontakteProfile?->vkontakte_profile_name,
            'vkontakte_post_id' => $promotable->vkontakte_post_id,
            'should_subscribe_profile' => $this->resource->should_subscribe_profile,
            'should_subscribe_group' => $this->resource->should_subscribe_group,
            'should_like' => $this->resource->should_like,
            'should_repost' => $this->resource->should_repost,
            'should_comment' => $this->resource->should_comment,
            'comment' => new CommentResource($this->resource->comment),
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'order_url' => $order->url,
        ];
    }
}
