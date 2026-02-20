<?php

namespace App\Networks\Telegram\Api\Resources;

class TelegramAuthorizingAccountResource extends TelegramAccountResource
{
    public function toArray($request)
    {
        return array_merge(parent::toArray($request), [
            'android_instance_id' => $this->resource->androidAccount->android_instance_id,
        ]);
    }
}
