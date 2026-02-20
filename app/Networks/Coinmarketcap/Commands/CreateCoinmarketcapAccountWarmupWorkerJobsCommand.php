<?php

namespace App\Networks\Coinmarketcap\Commands;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Networks\Coinmarketcap\Managers\Actions\CoinmarketcapAccountWarmupActionManager;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccount;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccountWarmupAction;
use Illuminate\Console\Command;

class CreateCoinmarketcapAccountWarmupWorkerJobsCommand extends Command
{
    protected $signature = 'worker-jobs:create-coinmarketcap-account-warmups
                            {quantity : Quantity of accounts}';

    protected $description = 'Create active Coinmarketcap accounts warm-up worker-jobs';

    public function handle(): void
    {
        $quantity = $this->argument('quantity');

        CoinmarketcapAccount::query()
            ->whereIn('status', [
                AccountStatus::registered,
            ])
            ->whereDoesntHave('actions', function ($query) {
                $query->whereHas('workerJob', function ($query) {
                    $query->whereIn('status', WorkerJobStatus::open());
                });
            })
            ->orderBy('warmup_count')
            ->take($quantity)
            ->get()
            ->each(function (CoinmarketcapAccount $coinmarketcapAccount) {
                app(CoinmarketcapAccountWarmupActionManager::class)
                    ->createAccountAction($coinmarketcapAccount, new CoinmarketcapAccountWarmupAction());
            });
    }
}
