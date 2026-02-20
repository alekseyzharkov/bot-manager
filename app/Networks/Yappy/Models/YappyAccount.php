<?php

namespace App\Networks\Yappy\Models;

use App\Enums\AccountStatus;
use App\Enums\Gender;
use App\Models\AbstractAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class YappyAccount extends AbstractAccount
{
    use HasFactory;

    protected const PROMOTABLE_ACTION_CLASS = YappyAction::class;

    protected $fillable = [
        'browser_profile_id',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'phone_number',
        'status',
        'registered_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'gender' => Gender::class,
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
    ];
}
