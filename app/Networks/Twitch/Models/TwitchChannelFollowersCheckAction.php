<?php

namespace App\Networks\Twitch\Models;

use App\Enums\ActionType;
use App\Traits\HasPromotable;

class TwitchChannelFollowersCheckAction extends TwitchAccountAbstractAction
{
    use HasPromotable;

    public $timestamps = false;

    public function getType(): ActionType
    {
        return ActionType::twitchChannelFollowersCheck;
    }
}
