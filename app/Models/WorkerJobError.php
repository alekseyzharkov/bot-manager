<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkerJobError extends Model
{
    use HasFactory;

    public $timestamps = false;

    public $casts = [
        'worker_job_started_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    protected $fillable = [
        'proxy_id',
        'error_message',
        'worker_job_started_at',
        'created_at',
        'bas_execution_time_seconds',
    ];

    public function workerJob(): BelongsTo
    {
        return $this->belongsTo(WorkerJob::class);
    }

    public function proxy(): BelongsTo
    {
        return $this->belongsTo(Proxy::class);
    }
}
