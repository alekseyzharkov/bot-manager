<?php

namespace App\Networks\Kick\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\AbstractComment;
use App\Models\Nickname;
use App\Networks\Kick\Managers\Actions\KickActionManager;
use App\Networks\Kick\Managers\Persons\KickAccountManager;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Kick\Models\KickAction;

class KickServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 10;

    protected const FAST_EXECUTION_MAX_ORDER_QUANTITY = 550;

    protected const FAST_EXECUTION_PRIORITY_SHIFTER = 1;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::registered,
    ];

    protected const ACCOUNT_CLASS = KickAccount::class;

    private const SHOULD_CHANGE_ACCOUNT_NICKNAME_CHANCE_PERCENT = 15;

    public function createAction(AbstractAccount $account): void
    {
        $action = new KickAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action->should_subscribe = $this->shouldSubscribe();
        $action->should_comment = $this->shouldComment();
        $action->should_watch_seconds = $this->shouldWatchSeconds();
        $action->should_like_quantity = $this->shouldLikeQuantity();
        $action->should_like = $this->shouldLike();
        $action->nickname()->associate($this->changeNicknameTo($account));
        $action->comment()->associate($this->comment());
        $action = app(KickActionManager::class)->setUnsubscribe($action);
        $action->save();
        $action->orders()->attach($this->order);

        $this->workerJobCreate(action: $action, browserProfile: $account->browserProfile);
    }

    protected function comment(): ?AbstractComment
    {
        return null;
    }

    protected function shouldWatchSeconds(): ?int
    {
        return null;
    }

    protected function shouldLikeQuantity(): ?int
    {
        return 0;
    }

    protected function changeNicknameTo(AbstractAccount $account): ?Nickname
    {
        if (!$account->nickname) {
            $randomInt = random_int(0, 100);
            if ($randomInt < self::SHOULD_CHANGE_ACCOUNT_NICKNAME_CHANCE_PERCENT) {
                return app(KickAccountManager::class)->freeNickname();
            }
        }
        return null;
    }

    protected function shouldLike(): bool
    {
        return false;
    }

    protected function options(): array
    {
        return [];
    }

    protected function shouldComment(): bool
    {
        return false;
    }

    protected function workerJobPriority(AbstractAction $action): int
    {
        $defaultPriority = $this->order->service->type->priority();

        return ($this->order->quantity <= static::FAST_EXECUTION_MAX_ORDER_QUANTITY)
            ? $defaultPriority + static::FAST_EXECUTION_PRIORITY_SHIFTER
            : $defaultPriority;
    }
}
