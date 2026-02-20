<?php

namespace App\Models;

use App\Enums\OrderRefillStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderRefill extends Model
{
    protected $attributes = [
        'current_quantity' => 0,
        'status' => OrderRefillStatus::inProgress,
    ];

    protected $fillable = [
        'order_id',
        'quantity',
        'current_quantity',
        'status',
    ];

    protected $casts = [
        'status' => OrderRefillStatus::class,
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function scopeInProgress(Builder $query): void
    {
        $query->where('status', OrderRefillStatus::inProgress);
    }
}
