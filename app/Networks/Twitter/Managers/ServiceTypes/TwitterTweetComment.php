<?php

namespace App\Networks\Twitter\Managers\ServiceTypes;

use App\Models\CustomComment;
use App\Models\Promotable;
use App\Models\Service;
use Illuminate\Support\Collection;

class TwitterTweetComment extends TwitterServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 20;

    public function manageOrderOptions(): void
    {
        $this->createCustomComments(data_get($this->order->options, 'comments'));
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return $this->anyAccountWithAllocatableStatus($limit);
    }

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int
    {
        return 0;
    }

    protected function shouldComment(): bool
    {
        return true;
    }

    protected function comment(): ?CustomComment
    {
        return CustomComment::find($this->selectComment());
    }
}
