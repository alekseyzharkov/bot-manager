<?php

namespace App\Networks\Vkontakte\Commands;

use App\Networks\Vkontakte\Managers\Persons\VkontakteAccountManager;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class InsertVkontakteAccountsCommand extends Command
{
    protected $signature = 'vkontakte-accounts:insert
                        {accounts_array_file_path : file with accounts credentials path or URL }';

    protected $description = 'Insert new VK account from file';

    public function handle(): void
    {
        $filePath = $this->argument('accounts_array_file_path');
        $accountsText = file_get_contents($filePath);
        $accountStrings = Str::of($accountsText)->explode("\n");

        foreach ($accountStrings as $accountString) {
            $accountCredentials = Str::of($accountString)->explode(':');

            app(VkontakteAccountManager::class)->create(
                phoneNumber: $accountCredentials[0],
                password: $accountCredentials[1],
                authCode: $accountCredentials[2]
            );
        }
    }
}
