<?php

namespace App\Models;

use App\Traits\HasAndroidAccount;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Thread extends Model
{
    use HasAndroidAccount;

    public $timestamps = false;

    protected $fillable = [
        'proxy_id',
        'browser_profile_id',
        'android_account_id',
    ];

    public function workerJob(): BelongsTo
    {
        return $this->belongsTo(WorkerJob::class);
    }

    public function proxy(): BelongsTo
    {
        return $this->belongsTo(Proxy::class);
    }

    public function browserProfile(): BelongsTo
    {
        return $this->belongsTo(BrowserProfile::class);
    }
}
