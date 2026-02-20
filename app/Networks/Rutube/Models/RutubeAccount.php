<?php

namespace App\Networks\Rutube\Models;

use App\Enums\AccountStatus;
use App\Models\AbstractAccount;
use App\Traits\HasEmail;
use App\Traits\HasNickname;

class RutubeAccount extends AbstractAccount
{
    use HasEmail;
    use HasNickname;

    protected const PROMOTABLE_ACTION_CLASS = RutubeAction::class;

    protected $fillable = [
        'first_name',
        'last_name',
        'password',
        'date_of_birth',
        'status',
        'warmup_count',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
        'warmup_count' => 0,
    ];
}
