<?php

namespace App\Networks\Twitter\Managers\Actions;

use App\Managers\Actions\DefaultActionTypeManager;
use App\Models\AbstractAction;
use App\Networks\Twitter\Managers\ActionErrors\TwitterActionErrorHandler;
use App\Networks\Twitter\Models\TwitterAction;
use App\Networks\Twitter\Models\TwitterChannel;
use Illuminate\Support\Collection;

class TwitterActionManager extends DefaultActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 200;
    protected const ERROR_HANDLE_MANAGER = TwitterActionErrorHandler::class;
    protected const UNSUBSCRIBE_ACTION_CLASS = TwitterAction::class;
    protected const UNSUBSCRIBE_PROMOTABLE_CLASS = TwitterChannel::class;

    public function accountPromotableWorkerJobsIds(AbstractAction $action, int $promotableId): ?Collection
    {
        return $this->baseAccountPromotableWorkerJobsIds($action, $promotableId);
    }
}
