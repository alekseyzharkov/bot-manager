<?php

namespace App\Networks\GooglePlay\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GoogleplayReviewResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'review' => $this->resource->review,
            'score' => $this->resource->score,
        ];
    }
}
