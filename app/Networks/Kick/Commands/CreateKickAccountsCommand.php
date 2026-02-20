<?php

namespace App\Networks\Kick\Commands;

use App\Networks\Kick\Managers\Actions\KickAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateKickAccountsCommand extends Command
{
    protected $signature = 'kick-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register kick accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(KickAccountRegistrationManager::class)->generate($quantity);
    }
}
