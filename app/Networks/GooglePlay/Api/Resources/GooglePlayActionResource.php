<?php

namespace App\Networks\GooglePlay\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GooglePlayActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;

        return [
            'id' => $this->resource->id,
            'should_review' => $this->resource->should_comment,
            'review' => new GoogleplayReviewResource($this->resource->comment),
            'android_application_name' => $promotable->name,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'order_url' => $order->url,
        ];
    }
}
