<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\GooglePlay\Models\AndroidAccountApplication;
use App\Networks\GooglePlay\Models\AndroidApplicationAction;
use App\Networks\Telegram\Models\TelegramAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AndroidAccount extends Model
{
    protected const PROMOTABLE_ACTION_CLASS = AndroidApplicationAction::class;

    protected $fillable = [
        'android_instance_id',
        'status',
    ];

    protected $casts = [
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
    ];

    public function accountApplications(): HasMany
    {
        return $this->hasMany(AndroidAccountApplication::class);
    }

    public function telegramAccounts(): HasMany
    {
        return $this->hasMany(TelegramAccount::class);
    }

    public function googleAccount(): HasOne
    {
        return $this->hasOne(GoogleAccount::class);
    }

    public function promotableActions(): HasMany
    {
        return $this->hasMany(static::PROMOTABLE_ACTION_CLASS);
    }
}
