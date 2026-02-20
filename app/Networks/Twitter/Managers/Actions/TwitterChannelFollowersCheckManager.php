<?php

namespace App\Networks\Twitter\Managers\Actions;

use App\Enums\ProxyCategory;
use App\Enums\ServiceType;
use App\Managers\Actions\ChannelCheckActionTypeManager;
use App\Networks\Twitter\Managers\ActionErrors\TwitterCheckActionErrorHandler;
use App\Networks\Twitter\Models\TwitterAccount;
use App\Networks\Twitter\Models\TwitterChannelFollowersCheckAction;

class TwitterChannelFollowersCheckManager extends ChannelCheckActionTypeManager
{
    public const CHANNEL_CHECK_FOLLOWERS_INTERVAL_DAYS = 30;
    protected const PROXY_CATEGORY = ProxyCategory::mobileForeign;

    protected const ERROR_HANDLE_MANAGER = TwitterCheckActionErrorHandler::class;
    protected const ACTION_CLASS = TwitterChannelFollowersCheckAction::class;
    protected const ACCOUNT_CLASS = TwitterAccount::class;
    protected const REFILLABLE_SERVICE_TYPES = [
        ServiceType::twitterFollowers,
    ];
}
