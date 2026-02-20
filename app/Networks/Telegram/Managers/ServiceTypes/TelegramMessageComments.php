<?php

namespace App\Networks\Telegram\Managers\ServiceTypes;

use App\Models\AbstractComment;
use App\Models\CustomComment;
use App\Models\Promotable;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TelegramMessageComments extends TelegramServiceTypeManager
{
    public function manageOrderOptions(): void
    {
        $this->createCustomComments(data_get($this->order->options, 'comments'));
    }

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        return 0;
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return app(static::ACCOUNT_CLASS)::query()
            ->whereIn('status', static::ALLOCATABLE_ACCOUNT_STATUSES)
            ->where('purpose', static::ACTION_TELEGRAM_ACCOUNTS_PURPOSE)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    protected function shouldSubscribe(): bool
    {
        return false;
    }

    protected function shouldComment(): bool
    {
        return true;
    }

    protected function orderExecutionDeadline(): Carbon
    {
        return $this->order->created_at->addMinutes(data_get($this->order->options, 'minutes'));
    }

    protected function comment(): ?AbstractComment
    {
        return CustomComment::find($this->selectComment());
    }
}
