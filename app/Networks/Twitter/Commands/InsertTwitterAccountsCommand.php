<?php

namespace App\Networks\Twitter\Commands;

use App\Managers\BrowserProfileManager;
use App\Managers\EmailManager;
use App\Networks\Twitter\Managers\Actions\TwitterAccountWarmupActionManager;
use App\Networks\Twitter\Managers\Persons\TwitterAccountManager;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class InsertTwitterAccountsCommand extends Command
{
    protected $signature = 'twitter-accounts:insert
                        {accounts_array_file_path : file with accounts credentials path or URL }';

    protected $description = 'Insert new Twitter accounts from file';

    public function handle(): void
    {
        $filePath = $this->argument('accounts_array_file_path');
        $accountsText = file_get_contents($filePath);
        $accountStrings = Str::of($accountsText)->explode("\n");

        foreach ($accountStrings as $accountString) {
            $accountCredentials = Str::of($accountString)->explode(':');
            $twitterAccount = app(TwitterAccountManager::class)->firstOrCreate(
                email: app(EmailManager::class)->create(
                    $accountCredentials[2],
                    $accountCredentials[3] ?? ''
                ),
                browserProfile: app(BrowserProfileManager::class)->getFreeForAccountType('twitterAccount'),
                login: $accountCredentials[0],
                password: $accountCredentials[1],
                tfaUrl: $accountCredentials[5] ?? ''
            );
            app(TwitterAccountWarmupActionManager::class)
                ->create($twitterAccount, TwitterAccountManager::DEFAULT_WARMUP_COUNT);
        }
    }
}
