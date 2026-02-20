<?php

namespace App\Networks\Telegram\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TelegramBotReferResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();

        return [
            'id' => $this->resource->id,
            'telegram_channel_id' => $order->promotable->telegram_channel_id,
            'order_id' => $order->id,
            'order_url' => $order->url,
            'telegram_account' => new TelegramAccountResource($this->resource->account),
        ];
    }
}
