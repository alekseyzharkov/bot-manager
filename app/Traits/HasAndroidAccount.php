<?php

namespace App\Traits;

use App\Models\AndroidAccount;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasAndroidAccount
{
    public function androidAccount(): BelongsTo
    {
        return $this->belongsTo(AndroidAccount::class);
    }
}
