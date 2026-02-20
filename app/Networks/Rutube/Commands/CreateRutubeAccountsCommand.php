<?php

namespace App\Networks\Rutube\Commands;

use App\Networks\Rutube\Managers\Actions\RutubeAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateRutubeAccountsCommand extends Command
{
    protected $signature = 'rutube-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register rutube accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(RutubeAccountRegistrationManager::class)->generate($quantity);
    }
}
