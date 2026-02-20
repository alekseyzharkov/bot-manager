<?php

namespace App\Networks\Telegram\Enums;

use App\Traits\HasArrays;

enum TelegramPurpose: string
{
    use HasArrays;

    case basic = 'basic';
    case firstComments = 'first_comments';
}
