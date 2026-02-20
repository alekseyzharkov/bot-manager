<?php

namespace App\Networks\Twitch\Managers\Actions;

use App\Enums\ServiceType;
use App\Managers\Actions\ChannelCheckActionTypeManager;
use App\Networks\Twitch\Managers\ActionErrors\TwitchChannelFollowersCheckErrorHandler;
use App\Networks\Twitch\Models\TwitchAccount;
use App\Networks\Twitch\Models\TwitchChannelFollowersCheckAction;

class TwitchChannelFollowersCheckManager extends ChannelCheckActionTypeManager
{
    public const CHANNEL_CHECK_FOLLOWERS_INTERVAL_DAYS = 30;

    protected const ERROR_HANDLE_MANAGER = TwitchChannelFollowersCheckErrorHandler::class;
    protected const ACTION_CLASS = TwitchChannelFollowersCheckAction::class;
    protected const ACCOUNT_CLASS = TwitchAccount::class;
    protected const REFILLABLE_SERVICE_TYPES = [
        ServiceType::twitchSubscribers,
    ];
}
