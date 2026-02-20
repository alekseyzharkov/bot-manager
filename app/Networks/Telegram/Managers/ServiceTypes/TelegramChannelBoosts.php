<?php

namespace App\Networks\Telegram\Managers\ServiceTypes;

use App\Enums\OrderStatus;
use App\Enums\WorkerJobStatus;
use App\Managers\OrderManager;
use App\Managers\WorkerJobsManager;
use App\Models\AbstractAction;
use App\Models\Promotable;
use App\Models\Service;
use App\Networks\Telegram\Enums\TelegramAccountBoostStatus;
use App\Networks\Telegram\Enums\TelegramAccountType;
use App\Networks\Telegram\Events\TelegramBoostActionsGenerated;
use App\Networks\Telegram\Managers\Persons\TelegramAccountBoostManager;
use App\Networks\Telegram\Models\TelegramAccountBoost;
use App\Networks\Telegram\Models\TelegramAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TelegramChannelBoosts extends TelegramServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 5;
    protected const BOOST_DAYS_COUNT = 1;
    protected const DEFAULT_WORKER_JOB_STATUS = WorkerJobStatus::paused;

    public function generateActions(): void
    {
        $requiredWorkerJobSlots = $this->requiredWorkerJobsQuantity();
        if ($requiredWorkerJobSlots <= 0) {
            return;
        }

        app(OrderManager::class)->setOrder($this->order)->setStatus(OrderStatus::onHold);

        $freeBoosts = TelegramAccountBoost::query()
            ->where('status', TelegramAccountBoostStatus::free)
            ->orWhere('frees_at', '<', now())
            ->limit($requiredWorkerJobSlots)
            ->get();

        if ($freeBoosts->isEmpty()) {
            return;
        }

        foreach ($freeBoosts as $boost) {
            $this->createBoostAction($boost);
        }

        event(new TelegramBoostActionsGenerated($this->order));
    }

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        return 0;
    }

    public function completeAction(AbstractAction $action, ?array $options = null): void
    {
        app(OrderManager::class)->setOrder($this->order)->incrementQuantity();

        app(TelegramAccountBoostManager::class)->deploy(
            $action->telegramAccountBoost,
            now(),
            now()->addDays(static::BOOST_DAYS_COUNT)
        );
    }

    public function removeActions(): void
    {
        $workerJobIds = $this->workerJobIds();

        TelegramAction::query()
            ->with(['telegramAccountBoost', 'workerJob'])
            ->whereHas('workerJob', function (Builder $query) use ($workerJobIds) {
                $query->whereIn('id', $workerJobIds);
            })
            ->eachById(function ($action) {
                app(TelegramAccountBoostManager::class)->free($action->telegramAccountBoost);
            }, 50);

        app(WorkerJobsManager::class)->cancelMany($workerJobIds);
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return app(static::ACCOUNT_CLASS)::query()
            ->whereIn('status', static::ALLOCATABLE_ACCOUNT_STATUSES)
            ->where('purpose', static::ACTION_TELEGRAM_ACCOUNTS_PURPOSE)
            ->where('type', TelegramAccountType::premium)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    public function defaultOrderStatus(): OrderStatus
    {
        return OrderStatus::onHold;
    }

    protected function shouldBoost(): bool
    {
        return true;
    }

    protected function createBoostAction(TelegramAccountBoost $boost)
    {
        DB::transaction(function () use ($boost) {
            $telegramAccount = $boost->telegramAccount;

            $telegramAction = $this->createTelegramAction($telegramAccount);

            app(TelegramAccountBoostManager::class)->book($boost, $telegramAction);

            $this->workerJobCreate(action: $telegramAction, browserProfile: $telegramAccount->browserProfile);
        }, 5);
    }
}
