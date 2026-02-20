<?php

namespace App\Managers\Proxies;

use App\Managers\Contracts\ProxyProviderContract;
use App\Models\Proxy;
use Illuminate\Support\Manager;

class ProxyProviderManager extends Manager
{
    private Proxy $proxy;

    public function setProxy(Proxy $proxy): self
    {
        $this->proxy = $proxy;

        return $this;
    }

    public function getDefaultDriver(): string
    {
        return $this->proxy->provider->name;
    }

    protected function createMobileProxyDriver(): ProxyProviderContract
    {
        return app(MobileProxyProxyProviderManager::class, ['proxy' => $this->proxy]);
    }

    protected function createProxySellerDriver(): ProxyProviderContract
    {
        return app(ProxySellerProxyProviderManager::class, ['proxy' => $this->proxy]);
    }
}
