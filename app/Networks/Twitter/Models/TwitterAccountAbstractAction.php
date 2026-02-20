<?php

namespace App\Networks\Twitter\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class TwitterAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'twitter_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(TwitterAccount::class, 'twitter_account_id');
    }
}
