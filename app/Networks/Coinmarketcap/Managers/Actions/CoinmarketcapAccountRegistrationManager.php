<?php

namespace App\Networks\Coinmarketcap\Managers\Actions;

use App\Managers\Actions\DefaultAccountActionTypeManager;
use App\Managers\BrowserProfileManager;
use App\Models\BrowserProfile;
use App\Models\WorkerJob;
use App\Networks\Coinmarketcap\Managers\ActionErrors\CoinmarketcapRegistrationErrorHandler;
use App\Networks\Coinmarketcap\Managers\Persons\CoinmarketcapAccountManager;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccountRegistrationAction;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class CoinmarketcapAccountRegistrationManager extends DefaultAccountActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 6;
    protected const ERROR_HANDLE_MANAGER = CoinmarketcapRegistrationErrorHandler::class;

    public function create(?BrowserProfile $browserProfile = null): void
    {
        if (!$browserProfile) {
            $browserProfile = app(BrowserProfileManager::class)
                ->getFreeForAccountTypeWithActiveGoogleAccount('coinmarketcapAccount', true);
        }

        if (!$browserProfile) {
            return;
        }

        if ($browserProfile->coinmarketcapAccount) {
            return;
        }

        $coinmarketcapAccount = app(CoinmarketcapAccountManager::class)->create($browserProfile);
        if ($coinmarketcapAccount) {
            $this->createAccountAction($coinmarketcapAccount, new CoinmarketcapAccountRegistrationAction());
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        $coinmarketcapUsername = data_get($options, 'coinmarketcap_username');
        if (!$coinmarketcapUsername) {
            throw new BadRequestHttpException('coinmarketcap_username parameter required');
        }

        app(CoinmarketcapAccountManager::class)->registered($workerJob->action->account, $coinmarketcapUsername);

        $this->workerJobComplete($workerJob, $options);
    }
}
