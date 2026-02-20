<?php

namespace App\Networks\Coinmarketcap\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CoinmarketcapAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'coinmarketcap_username' => $this->resource->coinmarketcap_username,
        ];
    }
}
