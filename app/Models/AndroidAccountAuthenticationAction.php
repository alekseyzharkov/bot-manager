<?php

namespace App\Models;

use App\Enums\ActionType;

class AndroidAccountAuthenticationAction extends AndroidAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::androidAccountAuthentication;
    }
}
