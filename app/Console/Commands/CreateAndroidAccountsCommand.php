<?php

namespace App\Console\Commands;

use App\Managers\AndroidAccountRegistrationManager;
use Illuminate\Console\Command;

class CreateAndroidAccountsCommand extends Command
{
    protected $signature = 'android-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs create/register android accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(AndroidAccountRegistrationManager::class)->generate($quantity);
    }
}
