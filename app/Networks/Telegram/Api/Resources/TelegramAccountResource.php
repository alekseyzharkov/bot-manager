<?php

namespace App\Networks\Telegram\Api\Resources;

use App\Networks\Telegram\Models\TelegramAccount;
use Illuminate\Http\Resources\Json\JsonResource;

class TelegramAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'android_status' => $this->resource->android_status,
            'app_id' => $this->resource->android_application_id,
            'max_app_id' => TelegramAccount::query()
                ->where('android_account_id', $this->resource->android_account_id)
                ->max('android_application_id'),
            'phone_number' => $this->resource->phone_number,
            'password' => $this->resource->password,
        ];
    }
}
