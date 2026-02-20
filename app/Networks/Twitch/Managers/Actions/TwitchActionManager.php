<?php

namespace App\Networks\Twitch\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Models\AbstractAction;
use App\Networks\Twitch\Managers\ActionErrors\TwitchActionErrorHandler;
use App\Networks\Twitch\Models\TwitchAction;
use App\Networks\Twitch\Models\TwitchChannel;
use Illuminate\Support\Collection;

class TwitchActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 150;
    protected const ERROR_HANDLE_MANAGER = TwitchActionErrorHandler::class;

    protected const UNSUBSCRIBE_ACTION_CLASS = TwitchAction::class;
    protected const UNSUBSCRIBE_PROMOTABLE_CLASS = TwitchChannel::class;
    protected const UNSUBSCRIBE_CHANNELS_COUNT = 2;
    protected const UNSUBSCRIBE_CHANNEL_AFTER_DAYS = 60;

    public function accountPromotableWorkerJobsIds(AbstractAction $action, int $promotableId): ?Collection
    {
        return $this->baseAccountPromotableWorkerJobsIds($action, $promotableId);
    }
}
