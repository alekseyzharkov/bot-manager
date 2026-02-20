<?php

namespace App\Networks\Linkedin\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class LinkedinAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'linkedin_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(LinkedinAccount::class, 'linkedin_account_id');
    }
}
