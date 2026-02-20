<?php

namespace App\Networks\Coinmarketcap\Listeners;

use App\Networks\Coinmarketcap\Managers\Actions\CoinmarketcapAccountRegistrationManager;
use App\Networks\Google\Events\GoogleAccountActivated;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateCoinmarketcapAccount implements ShouldQueue
{
    public $queue = 'default';

    public function handle(GoogleAccountActivated $event): void
    {
        $googleAccount = $event->googleAccount;

        app(CoinmarketcapAccountRegistrationManager::class)->create($googleAccount->browserProfile);
    }
}
