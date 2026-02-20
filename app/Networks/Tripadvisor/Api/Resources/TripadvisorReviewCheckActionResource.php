<?php

namespace App\Networks\Tripadvisor\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TripadvisorReviewCheckActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'tripadvisor_review_url' => $this->resource->tripadvisor_review_url,
        ];
    }
}
