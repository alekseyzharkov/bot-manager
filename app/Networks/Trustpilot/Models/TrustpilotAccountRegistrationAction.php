<?php

namespace App\Networks\Trustpilot\Models;

use App\Enums\ActionType;

class TrustpilotAccountRegistrationAction extends TrustpilotAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::trustpilotAccountRegistration;
    }
}
