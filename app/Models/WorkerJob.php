<?php

namespace App\Models;

use App\Enums\ActionType;
use App\Enums\ProxyCategory;
use App\Enums\WorkerJobStatus;
use App\Traits\HasAndroidAccount;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WorkerJob extends Model
{
    use HasFactory;
    use HasAndroidAccount;

    public $casts = [
        'status' => WorkerJobStatus::class,
        'action_type' => ActionType::class,
        'proxy_category' => ProxyCategory::class,
        'planned_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    protected $fillable = [
        'proxy_category',
        'browser_profile_id',
        'android_account_id',
        'api_token',
        'priority',
        'status',
        'planned_at',
        'started_at',
        'ended_at',
        'bas_execution_time_seconds',
    ];

    protected $attributes = [
        'status' => WorkerJobStatus::new,
    ];

    public function errors(): HasMany
    {
        return $this->hasMany(WorkerJobError::class);
    }

    public function action(): MorphTo
    {
        return $this->morphTo();
    }

    public function browserProfile(): BelongsTo
    {
        return $this->belongsTo(BrowserProfile::class);
    }

    public function thread(): HasOne
    {
        return $this->hasOne(Thread::class);
    }

    public function isCompletable(): bool
    {
        return $this->status != WorkerJobStatus::completed;
    }

    public function isNewable(): bool
    {
        return in_array($this->status, [WorkerJobStatus::inProcess, WorkerJobStatus::new]);
    }
}
