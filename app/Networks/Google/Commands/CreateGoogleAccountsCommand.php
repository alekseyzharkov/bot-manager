<?php

namespace App\Networks\Google\Commands;

use App\Networks\Google\Managers\Actions\GoogleAccountPrewarmupManager;
use Illuminate\Console\Command;

class CreateGoogleAccountsCommand extends Command
{
    protected $signature = 'google-accounts:create
                        {quantity : Quantity of accounts}';

    protected $description = 'Create jobs for create google accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(GoogleAccountPrewarmupManager::class)->generateGoogleAccountsWithPrewarmupActions($quantity);
    }
}
