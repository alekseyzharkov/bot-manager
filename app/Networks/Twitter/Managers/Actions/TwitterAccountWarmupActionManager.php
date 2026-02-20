<?php

namespace App\Networks\Twitter\Managers\Actions;

use App\Enums\ProxyCategory;
use App\Models\AbstractAction;
use App\Models\WorkerJob;
use App\Networks\Twitter\Managers\ActionErrors\TwitterWarmupActionErrorHandler;
use App\Networks\Twitter\Managers\Persons\TwitterAccountManager;
use App\Networks\Twitter\Models\TwitterAccount;
use App\Networks\Twitter\Models\TwitterAccountWarmupAction;
use App\Networks\Twitter\Models\TwitterAction;
use App\Networks\Twitter\Models\TwitterChannel;
use App\Networks\Youtube\Managers\Actions\WarmupActionTypeManager;
use Illuminate\Support\Collection;

class TwitterAccountWarmupActionManager extends WarmupActionTypeManager
{
    protected const MAX_CONCURRENT_JOBS_QUANTITY = 20;
    protected const ERROR_HANDLE_MANAGER = TwitterWarmupActionErrorHandler::class;
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;

    protected const UNSUBSCRIBE_ACTION_CLASS = TwitterAction::class;
    protected const UNSUBSCRIBE_PROMOTABLE_CLASS = TwitterChannel::class;
    protected const UNSUBSCRIBE_CHANNELS_COUNT = 2;
    protected const UNSUBSCRIBE_CHANNEL_AFTER_DAYS = 60;

    public function create(TwitterAccount $twitterAccount, int $quantity): void
    {
        for ($i = 0; $i < $quantity; $i++) {
            $this->createWarmupAction($twitterAccount, $i);
        }
    }

    public function complete(WorkerJob $workerJob, ?array $options = null): void
    {
        app(TwitterAccountManager::class)->warmUpComplete($workerJob->action->account);

        $this->workerJobComplete($workerJob, $options);
    }

    public function createWarmupAction(TwitterAccount $twitterAccount, int $counter = 0): void
    {
        $action = new TwitterAccountWarmupAction();
        $action->account()->associate($twitterAccount);
        $action = $this->setUnsubscribe($action);
        $action->save();

        $this->workerJobCreate(action: $action, browserProfile: $twitterAccount->browserProfile, counter: $counter);
    }

    public function accountPromotableWorkerJobsIds(AbstractAction $action, int $promotableId): ?Collection
    {
        return $this->baseAccountPromotableWorkerJobsIds($action, $promotableId);
    }
}
