<?php

namespace App\Networks\Telegram\Managers\ServiceTypes;

use App\Enums\OrderStatus;
use App\Enums\ProxyCategory;
use App\Enums\WorkerJobStatus;
use App\Models\AbstractAccount;
use App\Models\Promotable;
use App\Models\Service;
use App\Models\WorkerJob;
use App\Networks\Telegram\Enums\TelegramPurpose;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramFirstCommentAction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class TelegramFirstComment extends TelegramServiceTypeManager
{
    protected const ACTION_TELEGRAM_ACCOUNTS_PURPOSE = TelegramPurpose::firstComments;
    protected const PROXY_CATEGORY = ProxyCategory::staticRussian;
    protected const PROMOTABLE_ACTIONS_RELATION_NAME = 'firstCommentActions';
    private const MAX_CHANNEL_QUANTITY_PER_ACCOUNT = 25;

    public function requiredWorkerJobsQuantity(): int
    {
        return count($this->chunkOrderChannels()) - $this->openActionWorkerJobsCount();
    }

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        return 0;
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return TelegramAccount::query()
            ->whereIn('status', static::ALLOCATABLE_ACCOUNT_STATUSES)
            ->where('purpose', static::ACTION_TELEGRAM_ACCOUNTS_PURPOSE)
            ->whereDoesntHave(static::PROMOTABLE_ACTIONS_RELATION_NAME, function (Builder $query) {
                $query->whereHas('orders', function (Builder $query) {
                    $query->whereIn('status', [
                        OrderStatus::inProcess,
                        OrderStatus::pending,
                        OrderStatus::onHold,
                        OrderStatus::error,
                        OrderStatus::inRefill,
                    ]);
                });
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    public function check(WorkerJob $workerJob): bool
    {
        return $this->keepWorkingCheck($workerJob);
    }

    protected function createTelegramAction(AbstractAccount $telegramAccount): TelegramFirstCommentAction
    {
        $telegramAction = new TelegramFirstCommentAction();
        $telegramAction->account()->associate($telegramAccount);
        $telegramAction->channels = $this->selectChannels();
        $telegramAction->save();

        $telegramAction->orders()->attach($this->order);

        return $telegramAction;
    }

    protected function workerJobPlannedAt(?int $counter = null): Carbon
    {
        return now();
    }

    private function chunkOrderChannels(): array
    {
        return array_chunk(
            array: data_get($this->order->options, 'channels', []),
            length: self::MAX_CHANNEL_QUANTITY_PER_ACCOUNT
        );
    }

    private function selectChannels(): array
    {
        $orderChannelChunks = $this->chunkOrderChannels();
        if (count($orderChannelChunks) > 0) {
            $usedChunks = $this->usedChannelChunks();
        }
        $unusedChunks = array_udiff($orderChannelChunks, $usedChunks ?? [], function ($a, $b) {
            return json_encode($a) == json_encode($b) ? 0 : -1;
        });

        return collect($unusedChunks)->first() ?? [];
    }

    private function usedChannelChunks()
    {
        return $this->order
            ->actions()
            ->whereHas('workerJob', function ($query) {
                return $query->whereIn('status', WorkerJobStatus::active());
            })
            ->pluck('channels')
            ->unique()
            ->filter()
            ->values()
            ->all();
    }
}
