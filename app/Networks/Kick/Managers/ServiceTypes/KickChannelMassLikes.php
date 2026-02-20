<?php

namespace App\Networks\Kick\Managers\ServiceTypes;

use App\Managers\OrderManager;
use App\Models\AbstractAction;

class KickChannelMassLikes extends KickServiceTypeManager
{
    private const LIKES_QUANTITY_PER_ACCOUNT = 10;

    public function completeAction(AbstractAction $action, ?array $options = null): void
    {
        app(OrderManager::class)->setOrder($this->order)->incrementQuantity(self::LIKES_QUANTITY_PER_ACCOUNT);
    }

    public function requiredWorkerJobsQuantity(): int
    {
        $requiredLikesQuantity =
            $this->order->quantity - $this->order->current_quantity - $this->openActionWorkerJobsCount();

        return ceil($requiredLikesQuantity / self::LIKES_QUANTITY_PER_ACCOUNT);
    }

    protected function shouldSubscribe(): bool
    {
        return true;
    }

    protected function shouldLikeQuantity(): ?int
    {
        return self::LIKES_QUANTITY_PER_ACCOUNT;
    }
}
