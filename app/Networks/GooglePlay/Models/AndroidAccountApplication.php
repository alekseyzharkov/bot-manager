<?php

namespace App\Networks\GooglePlay\Models;

use App\Models\AbstractAccount;
use App\Networks\GooglePlay\Enums\ApplicationStatus;
use App\Traits\HasAndroidAccount;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AndroidAccountApplication extends AbstractAccount
{
    use HasAndroidAccount;

    public $timestamps = false;

    protected $fillable = [
        'android_account_id',
        'android_application_id',
        'status',
        'installed_at',
    ];

    protected $casts = [
        'status' => ApplicationStatus::class,
        'installed_at' => 'datetime',
    ];

    protected $attributes = [
        'status' => ApplicationStatus::pending,
    ];

    public function androidApplication(): BelongsTo
    {
        return $this->belongsTo(AndroidApplication::class);
    }
}
