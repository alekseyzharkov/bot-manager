<?php

namespace App\Networks\Google\Models;

use App\Enums\ActionType;

class GoogleAccountEnableOtpAction extends GoogleAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::googleAccountEnableOtp;
    }
}
