<?php

namespace App\Models;

use App\Enums\ProxyCategory;
use App\Enums\ProxyProvider;
use App\Enums\ProxyStatus;
use App\Enums\ProxyType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proxy extends Model
{
    use HasFactory;

    private const DEFAULT_MAX_THREADS = 3;

    protected $fillable = [
        'type',
        'category',
        'provider',
        'status',
        'max_threads',
        'login',
        'password',
        'host',
        'port',
        'external_data',
    ];

    protected $casts = [
        'type' => ProxyType::class,
        'status' => ProxyStatus::class,
        'category' => ProxyCategory::class,
        'provider' => ProxyProvider::class,
        'external_data' => 'json',
    ];

    protected $attributes = [
        'max_threads' => self::DEFAULT_MAX_THREADS,
    ];

    public function browserProfiles(): BelongsToMany
    {
        return $this->belongsToMany(BrowserProfile::class);
    }

    public function threads(): HasMany
    {
        return $this->hasMany(Thread::class);
    }

    public function workerJobErrors(): HasMany
    {
        return $this->hasMany(WorkerJobError::class);
    }

    public function isFrozen(): bool
    {
        return $this->status == ProxyStatus::frozen;
    }
}
