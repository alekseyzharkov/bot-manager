<?php

namespace App\Networks\Coingecko\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CoingeckoActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;

        return [
            'id' => $this->resource->id,
            'currency_name' => $promotable->name,
            'should_add_to_watchlist' => $this->resource->should_add_to_watchlist,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'order_url' => $order->url,
        ];
    }
}
