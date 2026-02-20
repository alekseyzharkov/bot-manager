<?php

namespace App\Networks\Tripadvisor\Commands;

use App\Networks\Tripadvisor\Managers\Actions\TripadvisorAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateTripadvisorAccountsCommand extends Command
{
    protected $signature = 'tripadvisor-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register tripadvisor accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(TripadvisorAccountRegistrationManager::class)->generate($quantity);
    }
}
