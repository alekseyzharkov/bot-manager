<?php

namespace App\Networks\Google\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class GoogleAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'google_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(GoogleAccount::class, 'google_account_id');
    }
}
