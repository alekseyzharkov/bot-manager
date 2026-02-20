<?php

namespace App\Networks\Coinmarketcap\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class CoinmarketcapAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'coinmarketcap_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(CoinmarketcapAccount::class, 'coinmarketcap_account_id');
    }
}
