<?php

namespace App\Networks\Vkontakte\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractComment;
use App\Networks\Vkontakte\Models\VkontakteAccount;
use App\Networks\Vkontakte\Models\VkontakteAction;

class VkontakteServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 100;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::active,
    ];

    protected const ACCOUNT_CLASS = VkontakteAccount::class;

    public function createAction(AbstractAccount $account): void
    {
        $action = new VkontakteAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_subscribe_profile = $this->shouldSubscribeProfile();
        $action->should_subscribe_group = $this->shouldSubscribeGroup();
        $action->should_like = $this->shouldLike();
        $action->should_repost = $this->shouldRepost();
        $action->should_comment = $this->shouldComment();
        $action->comment()->associate($this->comment());
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function comment(): ?AbstractComment
    {
        return null;
    }

    protected function shouldLike(): bool
    {
        return false;
    }

    protected function shouldSubscribeProfile(): bool
    {
        return false;
    }

    protected function shouldSubscribeGroup(): bool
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
}
