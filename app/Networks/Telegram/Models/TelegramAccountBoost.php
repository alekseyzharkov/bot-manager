<?php

namespace App\Networks\Telegram\Models;

use App\Networks\Telegram\Enums\TelegramAccountBoostStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TelegramAccountBoost extends Model
{
    public const BOOSTS_PER_ACCOUNT_QUANTITY = 4;

    protected $fillable = [
        'telegram_account_id',
        'status',
        'deployed_at',
        'frees_at',
    ];

    protected $casts = [
        'status' => TelegramAccountBoostStatus::class,
        'deployed_at' => 'datetime',
        'frees_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => TelegramAccountBoostStatus::free,
    ];

    public function telegramAccount(): BelongsTo
    {
        return $this->belongsTo(TelegramAccount::class);
    }

    public function telegramActions(): HasMany
    {
        return $this->hasMany(TelegramAction::class);
    }
}
