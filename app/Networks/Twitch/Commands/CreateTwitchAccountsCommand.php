<?php

namespace App\Networks\Twitch\Commands;

use App\Networks\Twitch\Managers\Actions\TwitchAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateTwitchAccountsCommand extends Command
{
    protected $signature = 'twitch-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register twitch accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(TwitchAccountRegistrationManager::class)->generate($quantity);
    }
}
