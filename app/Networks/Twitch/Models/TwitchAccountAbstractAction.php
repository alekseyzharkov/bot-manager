<?php

namespace App\Networks\Twitch\Models;

use App\Models\AbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class TwitchAccountAbstractAction extends AbstractAction
{
    protected $fillable = [
        'twitch_account_id',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(TwitchAccount::class, 'twitch_account_id');
    }
}
