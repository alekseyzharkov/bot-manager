<?php

namespace App\Networks\Linkedin\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LinkedinActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;

        return [
            'id' => $this->resource->id,
            'should_follow_company' => $this->resource->should_follow_company,
            'should_follow_profile' => $this->resource->should_follow_profile,
            'should_react' => $this->resource->should_react,
            'linkedin_company_id' => $promotable->linkedin_company_id,
            'linkedin_profile_id' => $promotable->linkedin_profile_id,
            'linkedin_post_id' => $promotable->linkedin_post_id,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'order_url' => $order->url,
        ];
    }
}
