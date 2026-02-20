<?php

namespace App\Networks\Yappy\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class YappyAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'first_name' => $this->resource->first_name,
            'last_name' => $this->resource->last_name,
            'gender' => $this->resource->gender->value,
            'day_of_birth' => $this->resource->date_of_birth->day,
            'month_of_birth' => $this->resource->date_of_birth->month,
            'year_of_birth' => $this->resource->date_of_birth->year,
            'status' => $this->resource->status,
            'phone_number' => $this->resource->phone_number,
        ];
    }
}
