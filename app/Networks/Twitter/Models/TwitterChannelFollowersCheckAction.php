<?php

namespace App\Networks\Twitter\Models;

use App\Enums\ActionType;
use App\Traits\HasPromotable;

class TwitterChannelFollowersCheckAction extends TwitterAccountAbstractAction
{
    use HasPromotable;

    public $timestamps = false;

    public function getType(): ActionType
    {
        return ActionType::twitterChannelFollowersCheck;
    }
}
