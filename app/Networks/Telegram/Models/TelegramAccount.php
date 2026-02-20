<?php

namespace App\Networks\Telegram\Models;

use App\Enums\AccountStatus;
use App\Models\AbstractAccount;
use App\Networks\Telegram\Enums\TelegramAccountType;
use App\Networks\Telegram\Enums\TelegramPurpose;
use App\Traits\HasAndroidAccount;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TelegramAccount extends AbstractAccount
{
    use HasAndroidAccount;

    protected const PROMOTABLE_ACTION_CLASS = TelegramAction::class;

    protected $fillable = [
        'android_application_id',
        'custom_id',
        'type',
        'phone_number',
        'password',
        'status',
        'android_status',
        'purpose',
        'premium_expiration_date',
        'authenticated_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'premium_expiration_date' => 'date',
        'authenticated_at' => 'date',
        'type' => TelegramAccountType::class,
        'status' => AccountStatus::class,
        'android_status' => AccountStatus::class,
        'purpose' => TelegramPurpose::class,
    ];

    protected $attributes = [
        'type' => TelegramAccountType::standard,
        'status' => AccountStatus::unauthorized,
        'android_status' => AccountStatus::unauthorized,
        'purpose' => TelegramPurpose::basic,
    ];

    public function boosts(): HasMany
    {
        return $this->hasMany(TelegramAccountBoost::class);
    }

    public function firstCommentActions(): HasMany
    {
        return $this->hasMany(TelegramFirstCommentAction::class);
    }

    public function botReferralsActions(): HasMany
    {
        return $this->hasMany(TelegramBotReferralsAction::class);
    }

    public function authenticationActions(): HasMany
    {
        return $this->hasMany(TelegramAccountAuthenticationAction::class);
    }

    public function authenticationCodeActions(): HasMany
    {
        return $this->hasMany(TelegramAuthenticationCodeAction::class);
    }

    public function androidAuthenticationActions(): HasMany
    {
        return $this->hasMany(TelegramAndroidAuthenticationAction::class);
    }
}
