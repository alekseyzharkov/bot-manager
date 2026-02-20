<?php

namespace App\Networks\Kick\Managers\Actions;

use App\Enums\ServiceType;
use App\Managers\Actions\ChannelCheckActionTypeManager;
use App\Networks\Kick\Managers\ActionErrors\KickChannelFollowersCheckErrorHandler;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Kick\Models\KickChannelFollowersCheckAction;

class KickChannelFollowersCheckManager extends ChannelCheckActionTypeManager
{
    public const CHANNEL_CHECK_FOLLOWERS_INTERVAL_DAYS = 30;

    protected const ERROR_HANDLE_MANAGER = KickChannelFollowersCheckErrorHandler::class;
    protected const ACTION_CLASS = KickChannelFollowersCheckAction::class;
    protected const ACCOUNT_CLASS = KickAccount::class;
    protected const REFILLABLE_SERVICE_TYPES = [
        ServiceType::kickSubscribers,
    ];
}
