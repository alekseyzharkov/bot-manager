<?php

namespace App\Networks\Coinmarketcap\Commands;

use App\Networks\Coinmarketcap\Managers\Actions\CoinmarketcapAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateCoinmarketcapAccountsCommand extends Command
{
    protected $signature = 'coinmarketcap-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register coinmarketcap accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(CoinmarketcapAccountRegistrationManager::class)->generate($quantity);
    }
}
