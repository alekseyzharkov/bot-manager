<?php

namespace App\Traits;

use App\Models\Nickname;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasNickname
{
    public function nickname(): BelongsTo
    {
        return $this->belongsTo(Nickname::class);
    }
}
