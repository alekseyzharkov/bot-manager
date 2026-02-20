<?php

namespace App\Networks\Twitter\Models;

use App\Enums\ActionType;

class TwitterAccountRegistrationAction extends TwitterAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::twitterAccountRegistration;
    }
}
