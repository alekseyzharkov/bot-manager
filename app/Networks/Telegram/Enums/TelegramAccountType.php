<?php

namespace App\Networks\Telegram\Enums;

use App\Traits\HasArrays;

enum TelegramAccountType: string
{
    use HasArrays;

    case standard = 'standard';
    case premium = 'premium';
}
