<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class AndroidAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'android_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(AndroidAccount::class, 'android_account_id');
    }
}
