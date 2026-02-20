<?php

namespace App\Networks\Telegram\Models;

use App\Enums\ActionType;

class TelegramAuthenticationCodeAction extends TelegramAccountAbstractAction
{
    public $timestamps = false;

    public function getType(): ActionType
    {
        return ActionType::telegramAuthenticationCode;
    }
}
