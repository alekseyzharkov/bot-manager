<?php

namespace App\Networks\Kick\Models;

use App\Enums\ActionType;

class KickAccountRegistrationAction extends KickAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::kickAccountRegistration;
    }
}
