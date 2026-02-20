<?php

namespace App\Networks\Rutube\Models;

use App\Enums\ActionType;

class RutubeAccountRegistrationAction extends RutubeAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::rutubeAccountRegistration;
    }
}
