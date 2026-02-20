<?php

namespace App\Networks\Coingecko\Listeners;

use App\Managers\BaseAccountManager;
use App\Networks\Google\Events\GoogleAccountBanned;
use Illuminate\Contracts\Queue\ShouldQueue;

class BanCoingeckoAccount implements ShouldQueue
{
    public $queue = 'default';

    public function handle(GoogleAccountBanned $event): void
    {
        if ($coingeckoAccount = $event->account->browserProfile->coingeckoAccount) {
            app(BaseAccountManager::class)->ban($coingeckoAccount);
        }
    }
}
