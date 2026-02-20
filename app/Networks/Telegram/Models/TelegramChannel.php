<?php

namespace App\Networks\Telegram\Models;

use App\Models\Promotable;

class TelegramChannel extends Promotable
{
    public $fillable = [
        'telegram_channel_id',
    ];
}
