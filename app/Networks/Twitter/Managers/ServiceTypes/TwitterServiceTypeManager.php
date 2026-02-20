<?php

namespace App\Networks\Twitter\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Enums\ProxyCategory;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\CustomComment;
use App\Networks\Twitter\Managers\Actions\TwitterAccountWarmupActionManager;
use App\Networks\Twitter\Models\TwitterAccount;
use App\Networks\Twitter\Models\TwitterAction;

class TwitterServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::active,
    ];

    protected const ACCOUNT_CLASS = TwitterAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = new TwitterAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_follow = $this->shouldFollow();
        $action->should_retweet = $this->shouldRetweet();
        $action->should_like = $this->shouldLike();
        $action->should_bookmark = $this->shouldBookmark();
        $action->should_listen_minutes = $this->shouldListenMinutes();
        $action->should_comment = $this->shouldComment();
        $action->comment()->associate($this->comment());
        $action = app(TwitterAccountWarmupActionManager::class)->setUnsubscribe($action);
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function comment(): ?CustomComment
    {
        return null;
    }

    protected function shouldComment(): bool
    {
        return false;
    }

    protected function shouldFollow(): bool
    {
        return false;
    }

    protected function shouldRetweet(): bool
    {
        return false;
    }

    protected function shouldLike(): bool
    {
        return false;
    }

    protected function shouldBookmark(): bool
    {
        return false;
    }

    protected function shouldListenMinutes(): ?int
    {
        return null;
    }
}
