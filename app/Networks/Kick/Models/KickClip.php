<?php

namespace App\Networks\Kick\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KickClip extends Promotable
{
    public $fillable = [
        'kick_clip_id',
        'kick_channel_id',
    ];

    public function kickChannel(): BelongsTo
    {
        return $this->belongsTo(KickChannel::class);
    }
}
