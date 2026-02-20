<?php

namespace App\Networks\Telegram\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelegramMessage extends Promotable
{
    public $fillable = [
        'telegram_message_id',
        'telegram_channel_id',
    ];

    public function telegramChannel(): BelongsTo
    {
        return $this->belongsTo(TelegramChannel::class);
    }
}
