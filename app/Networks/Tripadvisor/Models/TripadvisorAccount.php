<?php

namespace App\Networks\Tripadvisor\Models;

use App\Enums\AccountStatus;
use App\Models\AbstractAccount;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TripadvisorAccount extends AbstractAccount
{
    protected const PROMOTABLE_ACTION_CLASS = TripadvisorAction::class;

    protected $fillable = [
        'status',
    ];

    protected $casts = [
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
    ];

    public function actions(): HasMany
    {
        return $this->hasMany(TripadvisorAction::class);
    }
}
