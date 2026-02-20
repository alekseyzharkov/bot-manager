<?php

namespace App\Networks\Rutube\Managers\ServiceTypes;

use App\Models\AbstractComment;
use App\Models\CustomComment;
use Illuminate\Support\Collection;

class RutubeComments extends RutubeServiceTypeManager
{
    public function manageOrderOptions(): void
    {
        $this->createCustomComments(data_get($this->order->options, 'comments'));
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
