<?php

namespace App\Traits;

use App\Models\Email;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasEmail
{
    public function email(): BelongsTo
    {
        return $this->belongsTo(Email::class);
    }
}
