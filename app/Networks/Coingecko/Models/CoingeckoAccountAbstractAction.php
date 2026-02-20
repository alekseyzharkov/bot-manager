<?php

namespace App\Networks\Coingecko\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class CoingeckoAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'coingecko_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(CoingeckoAccount::class, 'coingecko_account_id');
    }
}
