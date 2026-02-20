<?php

namespace App\Networks\Rutube\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class RutubeAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'rutube_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(RutubeAccount::class, 'rutube_account_id');
    }
}
