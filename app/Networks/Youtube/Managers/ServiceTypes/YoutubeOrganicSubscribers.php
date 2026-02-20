<?php

namespace App\Networks\Youtube\Managers\ServiceTypes;

use App\Enums\WorkerJobStatus;
use App\Models\AbstractAction;
use App\Networks\Youtube\Managers\Actions\YoutubeOrganicWarmupManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class YoutubeOrganicSubscribers extends YoutubeSubscribers
{
    protected const LIKE_CHANCE = 0.95;

    public function completeAction(AbstractAction $action, ?array $options = null): void
    {
        parent::completeAction($action, $options);

        app(YoutubeOrganicWarmupManager::class)->create($action->account, $action->promotable);
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return app(static::ACCOUNT_CLASS)::query()
            ->whereIn('status', static::ALLOCATABLE_ACCOUNT_STATUSES)
            ->whereDoesntHave(static::PROMOTABLE_ACTIONS_RELATION_NAME, function (Builder $query) {
                $query->whereMorphedTo('promotable', $this->order->promotable)
                    ->whereHas('workerJob', function (Builder $query) {
                        $query->whereIn('status', WorkerJobStatus::openWithFailed());
                    });
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    protected function shouldEnableNotify(): bool
    {
        return true;
    }
}
