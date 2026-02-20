<?php

namespace App\Networks\Coinmarketcap\Models;

use App\Enums\AccountStatus;
use App\Models\AbstractAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CoinmarketcapAccount extends AbstractAccount
{
    use HasFactory;

    protected const PROMOTABLE_ACTION_CLASS = CoinmarketcapAction::class;

    protected $fillable = [
        'status',
        'coinmarketcap_username',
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
        return $this->hasMany(CoinmarketcapAction::class);
    }
}
