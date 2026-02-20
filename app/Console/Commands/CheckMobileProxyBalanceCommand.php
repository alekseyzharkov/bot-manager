<?php

namespace App\Console\Commands;

use App\Managers\MobileProxyManager;
use Illuminate\Console\Command;

class CheckMobileProxyBalanceCommand extends Command
{
    protected $signature = 'proxies:check-balance';

    protected $description = 'Smart check MobileProxy balance';

    public function handle(): void
    {
        app(MobileProxyManager::class)->checkProxiesExpirationsWithBalance();
    }
}
