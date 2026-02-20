<?php

namespace App\Networks\Rutube\Api\Resources;

use App\Http\Resources\Api\EmailResource;
use Illuminate\Http\Resources\Json\JsonResource;

class RutubeAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'first_name' => $this->resource->first_name,
            'last_name' => $this->resource->last_name,
            'password' => $this->resource->password,
            'day_of_birth' => $this->resource->date_of_birth->day,
            'month_of_birth' => $this->resource->date_of_birth->month,
            'year_of_birth' => $this->resource->date_of_birth->year,
            'nickname' => $this->resource->nickname->nickname,
            'email' => new EmailResource($this->resource->email),
        ];
    }
}
