<?php

namespace App\Networks\Linkedin\Commands;

use App\Networks\Linkedin\Managers\Actions\LinkedinAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateLinkedinAccountsCommand extends Command
{
    protected $signature = 'linkedin-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register linkedin accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(LinkedinAccountRegistrationManager::class)->generate($quantity);
    }
}
