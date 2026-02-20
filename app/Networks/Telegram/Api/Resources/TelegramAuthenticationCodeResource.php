<?php

namespace App\Networks\Telegram\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TelegramAuthenticationCodeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'code' => $this->resource?->authentication_code,
        ];
    }
}
