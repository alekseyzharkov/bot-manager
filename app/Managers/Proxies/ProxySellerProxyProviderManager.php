<?php

namespace App\Managers\Proxies;

use App\Managers\Abstracts\AbstractProxyProviderManager;
use App\Managers\Contracts\ProxyProviderContract;

class ProxySellerProxyProviderManager extends AbstractProxyProviderManager implements ProxyProviderContract
{
    public function reset(): ?array
    {
        return [];
    }

    public function unstuck(): void
    {
    }
}
