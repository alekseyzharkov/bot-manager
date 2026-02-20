<?php

namespace App\Networks\Linkedin\Models;

use App\Enums\AccountStatus;
use App\Models\AbstractAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LinkedinAccount extends AbstractAccount
{
    use HasFactory;

    protected const PROMOTABLE_ACTION_CLASS = LinkedinAction::class;

    protected $fillable = [
        'status',
        'registered_at',
    ];

    protected $casts = [
        'registered_at' => 'date',
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
    ];
}
