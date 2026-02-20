<?php

namespace App\Networks\Telegram\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TelegramFirstCommentActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();

        return [
            'id' => $this->resource->id,
            'account_text' => data_get($order->options, 'account_text'),
            'account_avatar_url' => data_get($order->options, 'account_avatar_url'),
            'account_name' => data_get($order->options, 'account_name'),
            'comments' => data_get($order->options, 'comments'),
            'channels' => $this->resource->channels ?? data_get($order->options, 'channels'),
            'quantity' => $order->quantity - $order->current_quantity,
            'order_id' => $order->id,
        ];
    }
}
