<?php

namespace App\Networks\Trustpilot\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TrustpilotActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        return [
            'id' => $this->resource->id,
            'review' => new TrustpilotReviewResource($this->resource->comment),
            'order_url' => $order->url,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
        ];
    }
}
