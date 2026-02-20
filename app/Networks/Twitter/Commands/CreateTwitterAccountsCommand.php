<?php

namespace App\Networks\Twitter\Commands;

use App\Networks\Twitter\Managers\Actions\TwitterAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateTwitterAccountsCommand extends Command
{
    protected $signature = 'twitter-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register twittter accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(TwitterAccountRegistrationManager::class)->generate($quantity);
    }
}
