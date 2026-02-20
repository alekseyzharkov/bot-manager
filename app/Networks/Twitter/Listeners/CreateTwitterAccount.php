<?php

namespace App\Networks\Twitter\Listeners;

use App\Networks\Google\Events\GoogleAccountActivated;
use App\Networks\Twitter\Managers\Actions\TwitterAccountRegistrationManager;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateTwitterAccount implements ShouldQueue
{
    public $queue = 'default';

    public function handle(GoogleAccountActivated $event): void
    {
        $googleAccount = $event->googleAccount;

        app(TwitterAccountRegistrationManager::class)->create($googleAccount->browserProfile);
    }
}
