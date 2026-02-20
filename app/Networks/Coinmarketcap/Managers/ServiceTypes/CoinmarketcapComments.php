<?php

namespace App\Networks\Coinmarketcap\Managers\ServiceTypes;

use App\Models\AbstractComment;
use App\Models\CustomComment;
use App\Models\Promotable;
use App\Models\Service;
use Illuminate\Support\Collection;

class CoinmarketcapComments extends CoinmarketcapServiceTypeManager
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
        return $this->anyAccountWithAllocatableStatus($limit);
    }

    protected function shouldComment(): bool
    {
        return true;
    }

    protected function comment(): ?AbstractComment
    {
        return CustomComment::find($this->selectComment());
    }
}
