<?php

namespace App\Networks\Coingecko\Models;

use App\Enums\ActionType;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class CoingeckoAction extends CoingeckoAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;

    public $timestamps = false;

    protected $fillable = [
        'coingecko_account_id',
        'should_add_to_watchlist',
    ];

    protected $casts = [
        'should_add_to_watchlist' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::coingecko;
    }
}
