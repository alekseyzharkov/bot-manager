<?php

namespace App\Networks\Coinmarketcap\Listeners;

use App\Managers\BaseAccountManager;
use App\Networks\Google\Events\GoogleAccountBanned;
use Illuminate\Contracts\Queue\ShouldQueue;

class BanCoinmarketcapAccount implements ShouldQueue
{
    public $queue = 'default';

    public function handle(GoogleAccountBanned $event): void
    {
        if ($coinmarketcapAccount = $event->account->browserProfile->coinmarketcapAccount) {
            app(BaseAccountManager::class)->ban($coinmarketcapAccount);
        }
    }
}
