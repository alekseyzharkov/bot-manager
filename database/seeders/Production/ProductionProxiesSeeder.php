<?php

namespace Database\Seeders\Production;

use App\Enums\CountryCode;
use App\Enums\ProxyStatus;
use App\Models\Proxy;
use Illuminate\Database\Seeder;

class ProductionProxiesSeeder extends Seeder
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

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        foreach (static::PROXIES as $proxy) {
            Proxy::firstOrCreate(['host' => $proxy['host'], 'port' => $proxy['port']], $proxy);
        }
    }
}
