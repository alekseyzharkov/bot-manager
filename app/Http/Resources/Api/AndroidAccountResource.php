<?php

namespace App\Http\Resources\Api;

use App\Models\AndroidAccount;
use App\Networks\Google\Api\Resources\GoogleAccountResource;
use Illuminate\Http\Resources\Json\JsonResource;

class AndroidAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'android_instance_id' => $this->resource->android_instance_id,
            'max_android_instance_id' => AndroidAccount::query()->max('android_instance_id'),
            'google_account' => new GoogleAccountResource($this->resource->googleAccount),
        ];
    }
}
