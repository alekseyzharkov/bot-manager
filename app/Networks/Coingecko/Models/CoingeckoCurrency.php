<?php

namespace App\Networks\Coingecko\Models;

use App\Models\Promotable;

class CoingeckoCurrency extends Promotable
{
    public $fillable = [
        'name',
    ];
}
