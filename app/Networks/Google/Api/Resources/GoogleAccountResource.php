<?php

namespace App\Networks\Google\Api\Resources;

use App\Enums\Gender;
use App\Http\Resources\Api\EmailResource;
use App\Http\Resources\Api\PhoneNumberResource;
use Illuminate\Http\Resources\Json\JsonResource;

class GoogleAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'first_name' => $this->resource->first_name,
            'last_name' => $this->resource->last_name,
            'login' => $this->resource->login,
            'password' => $this->resource->password,
            'day_of_birth' => $this->resource->date_of_birth->day,
            'month_of_birth' => $this->resource->date_of_birth->month,
            'year_of_birth' => $this->resource->date_of_birth->year,
            'gender' => (int)($this->resource->gender !== Gender::female) + 1,
            'phone_numbers' => PhoneNumberResource::collection($this->resource->phoneNumbers),
            'verification_email' => new EmailResource($this->resource->email()->first()),
        ];
    }
}
