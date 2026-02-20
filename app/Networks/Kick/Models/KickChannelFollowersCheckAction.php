<?php

namespace App\Networks\Kick\Models;

use App\Enums\ActionType;
use App\Traits\HasPromotable;

class KickChannelFollowersCheckAction extends KickAccountAbstractAction
{
    use HasPromotable;

    public $timestamps = false;

    public function getType(): ActionType
    {
        return ActionType::kickChannelFollowersCheck;
    }
}
