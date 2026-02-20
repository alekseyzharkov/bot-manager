<?php

namespace App\Networks\Coingecko\Listeners;

use App\Networks\Coingecko\Managers\Actions\CoingeckoAccountRegistrationManager;
use App\Networks\Google\Events\GoogleAccountActivated;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateCoingeckoAccount implements ShouldQueue
{
    public $queue = 'default';

    public function handle(GoogleAccountActivated $event): void
    {
        $googleAccount = $event->googleAccount;

        app(CoingeckoAccountRegistrationManager::class)->create($googleAccount->browserProfile);
    }
}
