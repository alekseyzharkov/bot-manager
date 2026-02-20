<?php

namespace App\Networks\Coingecko\Models;

use App\Enums\AccountStatus;
use App\Models\AbstractAccount;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoingeckoAccount extends AbstractAccount
{
    protected const PROMOTABLE_ACTION_CLASS = CoingeckoAction::class;

    protected $fillable = [
        'status',
        'warmup_count',
    ];

    protected $casts = [
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
        'warmup_count' => 0,
    ];

    public function actions(): HasMany
    {
        return $this->hasMany(CoingeckoAction::class);
    }
}
