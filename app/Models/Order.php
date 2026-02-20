<?php

namespace App\Models;

use App\Enums\OrderCancelReason;
use App\Enums\OrderStatus;
use App\Traits\HasPromotable;
use Clickadilla\Money\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Order extends Model
{
    use HasFactory;
    use HasPromotable;

    public const DEFAULT_PRICING_PER = 1000;

    protected $attributes = [
        'current_quantity' => 0,
        'status' => OrderStatus::pending,
        'cancel_reason' => null,
        'options' => '[]',
    ];

    protected $fillable = [
        'user_id',
        'service_id',
        'start_count',
        'quantity',
        'current_quantity',
        'status',
        'options',
        'completed_at',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'cancel_reason' => OrderCancelReason::class,
        'price' => MoneyCast::class,
        'options' => 'json',
        'completed_at' => 'datetime',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function refills(): HasMany
    {
        return $this->hasMany(OrderRefill::class);
    }

    public function actions(): MorphToMany
    {
        return $this->morphedByMany($this->service->type->actionClass(), 'orderable');
    }

    public function comments(): MorphToMany
    {
        return $this->morphedByMany($this->service->type->commentsClass(), 'commentable');
    }

    public function isOpen(): bool
    {
        return !in_array($this->status, OrderStatus::closed());
    }
}
