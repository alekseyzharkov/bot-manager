<?php

namespace App\Networks\Google\Listeners;

use App\Events\AndroidAccountInitialised;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;
use Illuminate\Contracts\Queue\ShouldQueue;

class LinkGoogleAccountToAndroidAccount implements ShouldQueue
{
    public $queue = 'default';

    public function handle(AndroidAccountInitialised $event): void
    {
        app(GoogleAccountManager::class)->associateAndroidAccount($event->androidAccount);
    }
}
