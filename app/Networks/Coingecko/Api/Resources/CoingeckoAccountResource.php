<?php

namespace App\Networks\Coingecko\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CoingeckoAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
        ];
    }
}
