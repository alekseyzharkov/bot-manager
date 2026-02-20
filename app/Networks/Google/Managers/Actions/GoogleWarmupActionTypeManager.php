<?php

namespace App\Networks\Google\Managers\Actions;

use App\Models\AbstractAction;
use App\Networks\Google\Managers\ActionErrors\GoogleAccountWarmupErrorHandler;
use App\Networks\Google\Models\GoogleAccountAbstractAction;
use App\Networks\Youtube\Managers\Actions\WarmupActionTypeManager;
use App\Networks\Youtube\Models\YoutubeAction;
use App\Networks\Youtube\Models\YoutubeChannel;
use Illuminate\Support\Collection;

class GoogleWarmupActionTypeManager extends WarmupActionTypeManager
{
    protected const ERROR_HANDLE_MANAGER = GoogleAccountWarmupErrorHandler::class;
    protected const UNSUBSCRIBE_CHANNELS_COUNT = 2;
    protected const UNSUBSCRIBE_CHANNEL_AFTER_DAYS = 60;
    protected const UNSUBSCRIBE_ACTION_CLASS = YoutubeAction::class;
    protected const UNSUBSCRIBE_PROMOTABLE_CLASS = YoutubeChannel::class;

    public function accountPromotableWorkerJobsIds(AbstractAction $action, int $promotableId): ?Collection
    {
        return $this->baseAccountPromotableWorkerJobsIds($action, $promotableId);
    }

    protected function setPolicies(GoogleAccountAbstractAction|AbstractAction $action)
    {
        $action->should_search_google = $this->generateBool($action);
        $action->should_search_youtube = $this->generateBool($action);
        $action->should_open_youtube_channel = $this->generateBool($action);
        $action->should_open_url = $this->generateBool($action);

        return $action;
    }

    private function generateBool(GoogleAccountAbstractAction $action): bool
    {
        $sum = (int)$action->should_search_google +
            (int)$action->should_search_youtube +
            (int)$action->should_open_url +
            (int)$action->should_open_youtube_channel +
            (int)$action->should_unsubscribe;

        if ($sum >= 2) {
            return false;
        }

        return array_rand([true, false]);
    }
}
