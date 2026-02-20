<?php

namespace App\Networks\Telegram\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class TelegramAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'telegram_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(TelegramAccount::class, 'telegram_account_id');
    }
}
