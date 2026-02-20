<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class ProxyResource extends JsonResource
{
    public const PROXY_PATTERN = '%s:%s@%s:%s';

    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'type' => $this->resource->type,
            'category' => $this->resource->category,
            'proxy' => sprintf(
                self::PROXY_PATTERN,
                $this->resource->login,
                $this->resource->password,
                $this->resource->host,
                $this->resource->port
            ),
        ];
    }
}
