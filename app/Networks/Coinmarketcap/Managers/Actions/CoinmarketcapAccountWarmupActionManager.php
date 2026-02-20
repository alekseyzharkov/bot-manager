<?php

namespace App\Networks\Coinmarketcap\Managers\Actions;

use App\Models\WorkerJob;
use App\Networks\Coinmarketcap\Managers\ActionErrors\CoinmarketcapWarmupActionErrorHandler;
use App\Networks\Coinmarketcap\Managers\Persons\CoinmarketcapAccountManager;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccount;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccountWarmupAction;
use App\Networks\Youtube\Managers\Actions\WarmupActionTypeManager;

class CoinmarketcapAccountWarmupActionManager extends WarmupActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 20;
    protected const ERROR_HANDLE_MANAGER = CoinmarketcapWarmupActionErrorHandler::class;

    public function create(CoinmarketcapAccount $coinmarketcapAccount, int $quantity): void
    {
        for ($i = 0; $i < $quantity; $i++) {
            $this->createAccountAction($coinmarketcapAccount, new CoinmarketcapAccountWarmupAction(), $i);
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(CoinmarketcapAccountManager::class)->warmUpComplete($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }
}
