<?php

namespace App\Networks\Twitter\Models;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Models\AbstractAccount;
use App\Traits\HasEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TwitterAccount extends AbstractAccount
{
    use HasEmail;

    protected const PROMOTABLE_ACTION_CLASS = TwitterAction::class;

    protected $fillable = [
        'status',
        'otp_secret',
        'registered_at',
        'twitter_nickname',
        'password',
        'first_name',
        'last_name',
        'gender',
        'country_code',
        'date_of_birth',
        'email_id',
        'options',
    ];

    protected $casts = [
        'options' => 'array',
        'registered_at' => 'date',
        'status' => AccountStatus::class,
        'gender' => Gender::class,
        'country_code' => CountryCode::class,
        'date_of_birth' => 'date',
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
    ];

    public function actions(): HasMany
    {
        return $this->hasMany(TwitterAction::class);
    }
}
