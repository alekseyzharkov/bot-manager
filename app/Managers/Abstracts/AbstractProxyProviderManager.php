<?php

namespace App\Managers\Abstracts;

use App\Managers\Contracts\ProxyProviderContract;
use App\Models\Proxy;

abstract class AbstractProxyProviderManager implements ProxyProviderContract
{
    abstract public function reset(): ?array;

    abstract public function unstuck(): void;

    public function __construct(protected Proxy $proxy)
    {
    }
}
