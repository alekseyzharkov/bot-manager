<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'url' => $this->resource->url,
            'promotable' => $this->resource->promotable,
            'options' => $this->resource->options,
            'status' => $this->resource->status->value,
            'created_at' => $this->resource->created_at->format('d/m/Y H:i:s'),
        ];
    }
}
