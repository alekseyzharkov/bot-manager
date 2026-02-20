<?php

namespace App\Networks\Telegram\Api\Resources;

use App\Http\Resources\Api\CommentResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TelegramActionResource extends JsonResource
{
    public function toArray($request)
    {
        $order = $this->resource->orders->first();
        $promotable = $this->resource->promotable;
        $telegramChannelId = $promotable->telegramChannel->telegram_channel_id ?? $promotable->telegram_channel_id;

        return [
            'id' => $this->resource->id,
            'should_subscribe' => $this->resource->should_subscribe,
            'should_comment' => $this->resource->should_comment,
            'should_boost' => $this->resource->should_boost,
            'telegram_channel_id' => $telegramChannelId,
            'order_id' => $order->id,
            'order_start_count' => $order->start_count,
            'comment' => new CommentResource($this->resource->comment),
            'order_url' => $order->url,
            'telegram_account' => new TelegramAccountResource($this->resource->account),
        ];
    }
}
