<?php

namespace App\Networks\Twitch\Managers\Actions;

use App\Enums\OrderStatus;
use App\Enums\ServiceType;
use App\Managers\Actions\ChannelStreamCheckManager;
use App\Models\Promotable;
use App\Networks\Twitch\Managers\ActionErrors\TwitchChannelStreamCheckErrorHandler;
use App\Networks\Twitch\Models\TwitchAccount;
use App\Networks\Twitch\Models\TwitchChannelStreamCheckAction;
use App\Reporters\OrdersReporter;
use Illuminate\Database\Eloquent\Collection;

class TwitchChannelStreamCheckManager extends ChannelStreamCheckManager
{
    protected const ERROR_HANDLE_MANAGER = TwitchChannelStreamCheckErrorHandler::class;
    protected const ACTION_CLASS = TwitchChannelStreamCheckAction::class;
    protected const ACCOUNT_CLASS = TwitchAccount::class;
    protected const ACTION_DELAY_MINUTES = 25;

    protected function pausedStreamOrdersWithPromotable(Promotable $twitchChannel): Collection
    {
        return app(OrdersReporter::class)
            ->statuses([
                OrderStatus::onHold,
            ])
            ->withPromotable($twitchChannel)
            ->serviceTypes([
                ServiceType::twitchPositiveComments,
                ServiceType::twitchComments,
            ])
            ->builder()
            ->get();
    }
}
