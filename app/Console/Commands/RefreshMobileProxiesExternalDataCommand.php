<?php

namespace App\Console\Commands;

use App\Managers\Proxies\MobileProxyProxyProviderManager;
use Illuminate\Console\Command;

class RefreshMobileProxiesExternalDataCommand extends Command
{
    protected $signature = 'mobile-proxy-proxies:refresh-external-data';

    protected $description = 'Refresh MobilePproxies external data';

    public function handle(): void
    {
        app(MobileProxyProxyProviderManager::class)->refreshExternalData();
    }
}
