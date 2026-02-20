<?php

namespace App\Networks\Twitter\Managers\Actions;

use App\Enums\ProxyCategory;
use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\BrowserProfile;
use App\Models\WorkerJob;
use App\Networks\Twitter\Managers\ActionErrors\TwitterAccountRegistrationErrorHandler;
use App\Networks\Twitter\Managers\Persons\TwitterAccountManager;
use App\Networks\Twitter\Models\TwitterAccountRegistrationAction;

class TwitterAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 6;
    protected const ERROR_HANDLE_MANAGER = TwitterAccountRegistrationErrorHandler::class;
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;

    public function create(?BrowserProfile $browserProfile = null): void
    {
        if (!$browserProfile) {
            $browserProfile = app(BrowserProfileManager::class)
                ->getFreeForAccountTypeWithActiveGoogleAccount('twitterAccount');
        }

        if (!$browserProfile) {
            return;
        }

        if ($browserProfile->twitterAccount) {
            return;
        }

        $twitterAccount = app(TwitterAccountManager::class)->create($browserProfile);
        if ($twitterAccount) {
            $this->createAccountAction($twitterAccount, new TwitterAccountRegistrationAction());
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(TwitterAccountManager::class)
            ->registered($workerJob->action->account, data_get($options, 'twitter_nickname'));

        $this->workerJobComplete($workerJob, $options);
    }
}
