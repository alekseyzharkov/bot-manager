<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class FailureResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'success' => false,
        ];
    }
}
