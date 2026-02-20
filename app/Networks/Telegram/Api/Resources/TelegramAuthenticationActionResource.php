<?php

namespace App\Networks\Telegram\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TelegramAuthenticationActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'telegram_account' => new TelegramAccountResource($this->resource->account),
        ];
    }
}
