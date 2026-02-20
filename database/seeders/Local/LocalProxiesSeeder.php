<?php

namespace Database\Seeders\Local;

use App\Enums\CountryCode;
use App\Enums\ProxyStatus;
use Database\Seeders\Production\ProductionProxiesSeeder;

class LocalProxiesSeeder extends ProductionProxiesSeeder
{
    public const PROXIES = [
        [
            'type' => 'http',
            'status' => ProxyStatus::active,
            'host' => 'cproxy.site',
            'port' => 12821,
            'login' => 'AF2Ahy',
            'password' => 'eH4uRKAa3Ek6',
            'country_code' => CountryCode::ru,
            'reset_url' => 'https://changeip.mobileproxy.space/?proxy_key=c8f738649d22c540f5528e96544fd831',
        ],
        [
            'type' => 'http',
            'status' => ProxyStatus::active,
            'host' => 'pproxy.site',
            'port' => 11303,
            'login' => 'at4eg8',
            'password' => 'pepHaRracdEN',
            'country_code' => CountryCode::en,
            'reset_url' => 'https://changeip.mobileproxy.space/?proxy_key=8e7b930cd0324a032710bce9c2b31c7c',
        ],
    ];
}
