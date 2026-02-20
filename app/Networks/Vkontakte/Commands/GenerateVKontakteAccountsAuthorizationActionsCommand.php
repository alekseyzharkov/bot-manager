<?php

namespace App\Networks\Vkontakte\Commands;

use App\Networks\Vkontakte\Managers\Actions\VkontakteAccountAuthenticationManager;
use Illuminate\Console\Command;

class GenerateVKontakteAccountsAuthorizationActionsCommand extends Command
{
    protected $signature = 'vkontakte-accounts:generate
                        {quantity : Quantity of accounts}';

    protected $description = 'Generate jobs for authorizing vkontakte accounts';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        app(VkontakteAccountAuthenticationManager::class)->generate($quantity);
    }
}
