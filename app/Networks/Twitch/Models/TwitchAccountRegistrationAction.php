<?php

namespace App\Networks\Twitch\Models;

use App\Enums\ActionType;

class TwitchAccountRegistrationAction extends TwitchAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::twitchAccountRegistration;
    }
}
