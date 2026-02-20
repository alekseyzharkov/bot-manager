<?php

namespace App\Networks\Google\Commands;

use App\Managers\BrowserProfileManager;
use App\Managers\EmailManager;
use App\Networks\Google\Managers\Actions\GoogleAccountWarmupManager;
use App\Networks\Google\Managers\Persons\GoogleAccountManager;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class InsertGoogleAccountsCommand extends Command
{
    protected $signature = 'google-accounts:insert
                        {accounts_array_file_path : file with accounts credentials path or URL }';

    protected $description = 'Insert new Google accounts from file';

    public function handle(): void
    {
        $filePath = $this->argument('accounts_array_file_path');
        $accountsText = file_get_contents($filePath);
        $accountStrings = Str::of($accountsText)->explode("\n");

        foreach ($accountStrings as $accountString) {
            $accountCredentials = Str::of($accountString)->explode(':');
            $googleAccount = app(GoogleAccountManager::class)->firstOrCreate(
                email: $accountCredentials[0],
                password: $accountCredentials[1],
                additionalEmail: app(EmailManager::class)->create(
                    $accountCredentials[2],
                    $accountCredentials[3] ?? ''
                ),
                browserProfile: app(BrowserProfileManager::class)->getFreeForAccountType('googleAccount')
            );
            app(GoogleAccountWarmupManager::class)->create($googleAccount, 1);
        }
    }
}
