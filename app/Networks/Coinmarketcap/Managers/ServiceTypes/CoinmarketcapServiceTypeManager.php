<?php

namespace App\Networks\Coinmarketcap\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractComment;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccount;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAction;

class CoinmarketcapServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 30;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::registered,
    ];

    protected const ACCOUNT_CLASS = CoinmarketcapAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = new CoinmarketcapAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_add_to_watchlist = $this->shouldAddToWatchlist();
        $action->should_follow = $this->shouldFollow();
        $action->should_like = $this->shouldLike();
        $action->should_repost = $this->shouldRepost();
        $action->should_comment = $this->shouldComment();
        $action->should_vote_positive = $this->shouldVotePositive();
        $action->should_vote_negative = $this->shouldVoteNegative();
        $action->comment()->associate($this->comment());
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function comment(): ?AbstractComment
    {
        return null;
    }

    protected function shouldAddToWatchlist(): bool
    {
        return false;
    }

    protected function shouldFollow(): bool
    {
        return false;
    }

    protected function shouldLike(): bool
    {
        return false;
    }

    protected function shouldComment(): bool
    {
        return false;
    }

    protected function shouldRepost(): bool
    {
        return false;
    }

    protected function shouldVotePositive(): bool
    {
        return false;
    }

    protected function shouldVoteNegative(): bool
    {
        return false;
    }
}
