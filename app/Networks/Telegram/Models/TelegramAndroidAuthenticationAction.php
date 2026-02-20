<?php

namespace App\Networks\Telegram\Models;

use App\Enums\ActionType;

class TelegramAndroidAuthenticationAction extends TelegramAccountAbstractAction
{
    protected $fillable = [
        'authentication_code',
        'telegram_account_id',
    ];

    public function getType(): ActionType
    {
        return ActionType::telegramAndroidAuthentication;
    }
}
