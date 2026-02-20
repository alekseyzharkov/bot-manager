<?php

namespace App\Networks\Coinmarketcap\Models;

use App\Models\Promotable;

class CoinmarketcapCurrency extends Promotable
{
    public $fillable = [
        'name',
    ];
}
