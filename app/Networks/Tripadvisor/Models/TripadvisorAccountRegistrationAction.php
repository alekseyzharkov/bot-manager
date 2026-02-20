<?php

namespace App\Networks\Tripadvisor\Models;

use App\Enums\ActionType;

class TripadvisorAccountRegistrationAction extends TripadvisorAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::tripadvisorAccountRegistration;
    }
}
