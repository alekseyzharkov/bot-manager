<?php

namespace App\Networks\Kick\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KickChannel extends Promotable
{
    use HasFactory;

    public $fillable = [
        'kick_channel_id',
    ];

    public function kickClips(): HasMany
    {
        return $this->hasMany(KickClip::class);
    }
}
