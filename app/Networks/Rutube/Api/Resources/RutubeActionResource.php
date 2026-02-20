<?php

namespace App\Networks\Rutube\Api\Resources;

use App\Http\Resources\Api\CommentResource;
use Illuminate\Http\Resources\Json\JsonResource;

class RutubeActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;

        return [
            'id' => $this->resource->id,
            'should_subscribe' => $this->resource->should_subscribe,
            'should_comment' => $this->resource->should_comment,
            'should_top' => $this->resource->should_top,
            'should_like' => $this->resource->should_like,
            'rutube_channel_id' => $promotable->rutube_channel_id,
            'rutube_video_id' => $promotable->rutube_video_id,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'comment' => new CommentResource($this->resource->comment),
            'order_url' => $order->url,
        ];
    }
}
