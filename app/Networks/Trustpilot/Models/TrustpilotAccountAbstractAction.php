<?php

namespace App\Networks\Trustpilot\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class TrustpilotAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'trustpilot_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(TrustpilotAccount::class, 'trustpilot_account_id');
    }
}
