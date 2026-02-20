<?php

namespace App\Networks\Kick\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class KickAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'kick_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(KickAccount::class, 'kick_account_id');
    }
}
