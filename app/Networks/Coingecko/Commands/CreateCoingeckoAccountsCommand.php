<?php

namespace App\Networks\Coingecko\Commands;

use App\Networks\Coingecko\Managers\Actions\CoingeckoAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateCoingeckoAccountsCommand extends Command
{
    protected $signature = 'coingecko-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register coingecko accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(CoingeckoAccountRegistrationManager::class)->generate($quantity);
    }
}
