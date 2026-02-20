<?php

namespace App\Networks\Twitter\Api\Resources;

use App\Http\Resources\Api\EmailResource;
use App\Networks\Twitter\Managers\Persons\TwitterAccountManager;
use Illuminate\Http\Resources\Json\JsonResource;

class TwitterAccountResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'status' => $this->resource->status,
            'twitter_nickname' => $this->resource->twitter_nickname,
            'twitter_password' => $this->resource->password,
            'first_name' => $this->resource->first_name,
            'last_name' => $this->resource->last_name,
            'gender' => $this->resource->gender?->value,
            'day_of_birth' => $this->resource->date_of_birth?->day,
            'month_of_birth' => $this->resource->date_of_birth?->month,
            'year_of_birth' => $this->resource->date_of_birth?->year,
            '2fa_url' => data_get($this->resource->options, '2fa_url'),
            'warmup_count' => $this->resource->warmup_count,
            'email' => new EmailResource($this->resource->email),
            'fast_action' => app(TwitterAccountManager::class)->fastAction($this->resource),
        ];
    }
}
