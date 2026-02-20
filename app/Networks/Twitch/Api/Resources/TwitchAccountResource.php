<?php

namespace App\Networks\Twitch\Api\Resources;

use App\Http\Resources\Api\EmailResource;
use Illuminate\Http\Resources\Json\JsonResource;

class TwitchAccountResource extends JsonResource
{
    public function toArray($request)
    {
        $birthDay = $this->resource->date_of_birth;

        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'username' => $this->resource->nickname->nickname,
            'password' => $this->resource->password,
            'day_of_birth' => $birthDay->day,
            'month_of_birth' => $birthDay->month,
            'year_of_birth' => $birthDay->year,
            'age' => $birthDay->age,
            'email' => new EmailResource($this->resource->email),
        ];
    }
}
