<?php

namespace App\Networks\Coinmarketcap\Models;

use App\Models\Promotable;

class CoinmarketcapProfile extends Promotable
{
    public $fillable = [
        'coinmarketcap_profile_id',
    ];
}
