<?php

namespace App\Networks\Kick\Managers\ServiceTypes;

use App\Enums\OrderStatus;
use App\Models\AbstractComment;
use App\Models\CustomComment;
use App\Models\Promotable;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class KickChannelComments extends KickServiceTypeManager
{
    protected const FAST_EXECUTION_MAX_ORDER_QUANTITY = 0;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const FAST_EXECUTION_PRIORITY_SHIFTER = 0;

    protected const JOB_ADD_MINUTES = 10;

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        return 0;
    }

    public function manageOrderOptions(): void
    {
        $this->createCustomComments(data_get($this->order->options, 'comments'));
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return $this->anyAccountWithAllocatableStatus($limit);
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
        return $this->order->created_at->addMinutes(static::JOB_ADD_MINUTES);
    }

    protected function comment(): ?AbstractComment
    {
        return CustomComment::find($this->selectComment());
    }
}
