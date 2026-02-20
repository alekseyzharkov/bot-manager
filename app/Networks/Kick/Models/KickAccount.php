<?php

namespace App\Networks\Kick\Models;

use App\Enums\AccountStatus;
use App\Models\AbstractAccount;
use App\Traits\HasEmail;
use App\Traits\HasNickname;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KickAccount extends AbstractAccount
{
    use HasFactory;
    use HasEmail;
    use HasNickname;

    protected const PROMOTABLE_ACTION_CLASS = KickAction::class;

    protected $fillable = [
        'username',
        'password',
        'date_of_birth',
        'status',
        'registered_at',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'registered_at' => 'date',
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
    ];
}
