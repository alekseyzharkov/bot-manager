<?php

namespace App\Networks\Yappy\Commands;

use App\Networks\Yappy\Managers\Actions\YappyAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateYappyAccountsCommand extends Command
{
    protected $signature = 'yappy-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register yappy accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(YappyAccountRegistrationManager::class)->generate($quantity);
    }
}
