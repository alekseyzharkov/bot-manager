<?php

namespace App\Networks\Yappy\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class YappyActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        return [
            'id' => $this->resource->id,
            'should_like' => $this->resource->should_like,
            'should_subscribe' => $this->resource->should_subscribe,
            'order_url' => $order->url,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
        ];
    }
}
