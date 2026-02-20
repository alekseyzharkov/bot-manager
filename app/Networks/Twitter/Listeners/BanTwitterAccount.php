<?php

namespace App\Networks\Twitter\Listeners;

use App\Managers\BaseAccountManager;
use App\Networks\Google\Events\GoogleAccountBanned;
use Illuminate\Contracts\Queue\ShouldQueue;

class BanTwitterAccount implements ShouldQueue
{
    public $queue = 'default';

    public function handle(GoogleAccountBanned $event): void
    {
        if ($twitterAccount = $event->account->browserProfile->twitterAccount) {
            app(BaseAccountManager::class)->ban($twitterAccount);
        }
    }
}
