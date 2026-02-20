<?php

namespace App\Networks\Yappy\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class YappyAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'yappy_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(YappyAccount::class, 'yappy_account_id');
    }
}
