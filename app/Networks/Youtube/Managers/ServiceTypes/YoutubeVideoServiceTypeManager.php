<?php

namespace App\Networks\Youtube\Managers\ServiceTypes;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Managers\ServiceTypes\DefaultServiceTypeManager;
use App\Models\AbstractAccount;
use App\Models\AbstractComment;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Youtube\Enums\YoutubeActionSource;
use App\Networks\Youtube\Models\YoutubeAction;

class YoutubeVideoServiceTypeManager extends DefaultServiceTypeManager
{
    protected const EXECUTION_SECONDS_PER_JOB = 200;
    protected const DEFAULT_ORDER_STATUS = OrderStatus::inProcess;

    protected const ALLOCATABLE_ACCOUNT_STATUSES = [
        AccountStatus::active,
    ];

    protected const ACCOUNT_CLASS = GoogleAccount::class;

    public function getEnterStrategy(YoutubeAction $youtubeAction): YoutubeAction
    {
        $promotable = $this->order->promotable;
        $videoInfo = $promotable->video_info;
        $randomSource = collect(YoutubeActionSource::active($promotable))->random();

        switch ($randomSource) {
            case YoutubeActionSource::search:
                $youtubeAction->enter_url = 'https://www.youtube.com';
                $youtubeAction->search_keyword = data_get($videoInfo, 'snippet.title');
                break;
            case YoutubeActionSource::index:
                $youtubeAction->enter_url = 'https://www.youtube.com';
                break;
            case YoutubeActionSource::channelPage:
                $youtubeAction->enter_url = 'https://www.youtube.com/channel/' . $promotable->youtube_channel_id;
                break;
            case YoutubeActionSource::direct:
                $youtubeAction->enter_url = 'https://www.youtube.com/watch?v=' . data_get($videoInfo, 'id');
                break;
        }

        $youtubeAction->enter_url_type = $randomSource->enterUrlType();
        $youtubeAction->source = $randomSource;

        return $youtubeAction;
    }

    public function createAction(AbstractAccount $account): void
    {
        $action = new YoutubeAction();
        $action->account()->associate($account);
        $action->promotable()->associate($this->order->promotable);
        $action = $this->getEnterStrategy($action);
        $action->should_like = $this->shouldLike();
        $action->should_subscribe = $this->shouldSubscribe();
        $action->should_enable_notify = $this->shouldEnableNotify();
        $action->should_comment = $this->shouldComment();
        $action->should_find_by_keywords = $this->shouldFindByKeywords();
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
        return random_int(0, 99) <= (static::LIKE_CHANCE * 100);
    }

    protected function shouldFindByKeywords(): bool
    {
        return false;
    }

    protected function shouldSubscribe(): bool
    {
        return false;
    }

    protected function shouldEnableNotify(): bool
    {
        return false;
    }

    protected function shouldComment(): bool
    {
        return false;
    }
}
