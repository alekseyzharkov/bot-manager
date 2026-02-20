<?php

namespace App\Networks\Tripadvisor\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class TripadvisorAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'tripadvisor_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(TripadvisorAccount::class, 'tripadvisor_account_id');
    }
}
