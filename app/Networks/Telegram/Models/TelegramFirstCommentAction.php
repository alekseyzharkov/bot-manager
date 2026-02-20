<?php

namespace App\Networks\Telegram\Models;

use App\Enums\ActionType;
use App\Traits\HasOrders;

class TelegramFirstCommentAction extends TelegramAccountAbstractAction
{
    use HasOrders;

    public $timestamps = false;

    protected $fillable = [
        'channels',
        'telegram_account_id',
    ];

    protected $casts = [
        'channels' => 'json',
    ];

    public function getType(): ActionType
    {
        return ActionType::telegramFirstComment;
    }
}
