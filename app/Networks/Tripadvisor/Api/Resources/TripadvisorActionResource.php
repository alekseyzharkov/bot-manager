<?php

namespace App\Networks\Tripadvisor\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TripadvisorActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;

        return [
            'id' => $this->resource->id,
            'should_comment' => $this->resource->should_comment,
            'tripadvisor_url' => $promotable->url,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'comment' => new TripadvisorReviewResource($this->resource->comment),
            'order_url' => $order->url,
        ];
    }
}
