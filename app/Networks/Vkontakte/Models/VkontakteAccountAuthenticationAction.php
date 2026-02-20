<?php

namespace App\Networks\Vkontakte\Models;

use App\Enums\ActionType;

class VkontakteAccountAuthenticationAction extends VkontakteAccountAbstractAction
{
    public function getType(): ActionType
    {
        return ActionType::vkontakteAccountAuthentication;
    }
}
