<?php

namespace App\Networks\Vkontakte\Models;

use App\Enums\AccountStatus;
use App\Models\AbstractAccount;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VkontakteAccount extends AbstractAccount
{
    protected const PROMOTABLE_ACTION_CLASS = VkontakteAction::class;

    protected $fillable = [
        'phone_number',
        'password',
        'auth_code',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
    ];

    public function authenticationAction(): HasOne
    {
        return $this->hasOne(VkontakteAccountAuthenticationAction::class);
    }
}
