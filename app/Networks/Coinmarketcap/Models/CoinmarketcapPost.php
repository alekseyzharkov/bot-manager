<?php

namespace App\Networks\Coinmarketcap\Models;

use App\Models\Promotable;

class CoinmarketcapPost extends Promotable
{
    public $fillable = [
        'coinmarketcap_post_id',
    ];
}
