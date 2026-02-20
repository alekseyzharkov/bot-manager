<?php

namespace App\Networks\Tripadvisor\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TripadvisorReviewResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'title' => $this->resource->title,
            'review' => $this->resource->review,
            'score' => $this->resource->score,
        ];
    }
}
