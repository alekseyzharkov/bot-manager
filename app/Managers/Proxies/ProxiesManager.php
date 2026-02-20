<?php

namespace App\Managers\Proxies;

use App\Enums\ProxyCategory;
use App\Enums\ProxyStatus;
use App\Models\Proxy;
use Illuminate\Database\Eloquent\Builder;

class ProxiesManager
{
    public function randomActiveProxyByCategory(ProxyCategory $category): Proxy
    {
        /** @var Proxy $proxy */
        $proxy = Proxy::query()
            ->where('status', ProxyStatus::active)
            ->where('category', $category)
            ->inRandomOrder()
            ->first();

        return $proxy;
    }

    public function getFreeProxy(?ProxyCategory $category = null): ?Proxy
    {
        /** @var Proxy $proxy */
        $proxy = Proxy::query()
            ->whereDoesntHave('threads')
            ->whereNotIn('status', [
                ProxyStatus::frozen,
            ])
            ->when($category, function (Builder $query, ProxyCategory $category) {
                $query->where('category', $category);
            })
            ->inRandomOrder()
            ->first();

        return $proxy;
    }
}
