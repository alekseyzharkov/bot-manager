<?php

namespace App\Networks\Telegram\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TelegramAction extends TelegramAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'telegram_account_id',
        'should_subscribe',
        'should_boost',
        'should_comment',
    ];

    protected $casts = [
        'should_subscribe' => 'boolean',
        'should_boost' => 'boolean',
        'should_comment' => 'boolean',
    ];

    public function telegramAccountBoost(): BelongsTo
    {
        return $this->belongsTo(TelegramAccountBoost::class);
    }

    public function getType(): ActionType
    {
        return ActionType::telegram;
    }
}
