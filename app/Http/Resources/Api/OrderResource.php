<?php

namespace App\Http\Resources\Api;

use App\Http\Resources\Resource;
use App\Managers\OrderManager;

class OrderResource extends Resource
{
    public function toArray($request)
    {
        $orderManager = app(OrderManager::class)->setOrder($this->resource);

        return [
            'id' => $this->resource->id,
            'quantity' => $this->resource->quantity,
            'start_count' => $this->resource->start_count,
            'current_quantity' => $this->resource->current_quantity,
            'price' => $this->formatDecimalMoney($this->resource->price),
            'status' => $this->resource->status->external(),
            'charge' => $this->formatDecimalMoney($orderManager->charge()),
            'payments' => PaymentResource::collection($this->resource->payments),
            'created_at' => $this->resource->created_at,
            'options' => $this->resource->options,
        ];
    }
}
