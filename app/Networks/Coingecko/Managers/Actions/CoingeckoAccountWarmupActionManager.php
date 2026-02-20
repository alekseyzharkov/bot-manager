<?php

namespace App\Networks\Coingecko\Managers\Actions;

use App\Models\WorkerJob;
use App\Networks\Coingecko\Managers\ActionErrors\CoingeckoWarmupActionErrorHandler;
use App\Networks\Coingecko\Managers\Persons\CoingeckoAccountManager;
use App\Networks\Coingecko\Models\CoingeckoAccount;
use App\Networks\Coingecko\Models\CoingeckoAccountWarmupAction;
use App\Networks\Youtube\Managers\Actions\WarmupActionTypeManager;

class CoingeckoAccountWarmupActionManager extends WarmupActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 20;
    protected const ERROR_HANDLE_MANAGER = CoingeckoWarmupActionErrorHandler::class;

    public function create(CoingeckoAccount $coingeckoAccount, int $quantity): void
    {
        for ($i = 0; $i < $quantity; $i++) {
            $this->createAccountAction($coingeckoAccount, new CoingeckoAccountWarmupAction(), $i);
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(CoingeckoAccountManager::class)->warmUpComplete($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }
}
