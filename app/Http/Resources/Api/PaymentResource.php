<?php

namespace App\Http\Resources\Api;

use App\Http\Resources\Resource;

class PaymentResource extends Resource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'amount' => $this->formatDecimalMoney($this->resource->amount),
            'type' => $this->resource->type,
            'created_at' => $this->resource->created_at,
        ];
    }
}
