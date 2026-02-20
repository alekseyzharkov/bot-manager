<?php

namespace App\Networks\Trustpilot\Commands;

use App\Networks\Trustpilot\Managers\Actions\TrustpilotAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateTrustpilotAccountsCommand extends Command
{
    protected $signature = 'trustpilot-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register trustpilot accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(TrustpilotAccountRegistrationManager::class)->generate($quantity);
    }
}
