<?php

namespace App\Networks\Trustpilot\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TrustpilotReviewResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'title' => $this->resource->title,
            'review' => $this->resource->review,
            'score' => $this->resource->score,
            'date' => $this->resource->date,
        ];
    }
}
