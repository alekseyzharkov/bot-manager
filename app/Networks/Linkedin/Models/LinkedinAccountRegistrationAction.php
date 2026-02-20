<?php

namespace App\Networks\Linkedin\Models;

use App\Enums\ActionType;

class LinkedinAccountRegistrationAction extends LinkedinAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::linkedinAccountRegistration;
    }
}
