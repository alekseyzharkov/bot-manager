<?php

namespace App\Networks\Kick\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Models\AbstractAction;
use App\Models\WorkerJob;
use App\Networks\Kick\Managers\ActionErrors\KickActionErrorHandler;
use App\Networks\Kick\Managers\Persons\KickAccountManager;
use App\Networks\Kick\Models\KickAction;
use App\Networks\Kick\Models\KickChannel;
use Illuminate\Support\Collection;

class KickActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 200;
    protected const ERROR_HANDLE_MANAGER = KickActionErrorHandler::class;

    protected const UNSUBSCRIBE_ACTION_CLASS = KickAction::class;
    protected const UNSUBSCRIBE_PROMOTABLE_CLASS = KickChannel::class;
    protected const UNSUBSCRIBE_CHANNELS_COUNT = 2;
    protected const UNSUBSCRIBE_CHANNEL_AFTER_DAYS = 60;

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        parent::complete($workerJob, $options);

        $action = $workerJob->action;
        if (data_get($options, 'nickname_changed') && $nickname = $action->nickname) {
            app(KickAccountManager::class)->changeNicknameTo($action->account, $nickname);
        }
    }

    public function accountPromotableWorkerJobsIds(AbstractAction $action, int $promotableId): ?Collection
    {
        return $this->baseAccountPromotableWorkerJobsIds($action, $promotableId);
    }
}
