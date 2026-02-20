<?php

namespace App\Networks\Google\Models;

use App\Enums\ActionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GoogleAccountRegistrationAction extends GoogleAccountAbstractAction
{
    use HasFactory;

    public function getType(): ActionType
    {
        return ActionType::googleAccountRegistration;
    }
}
