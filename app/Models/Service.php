<?php

namespace App\Models;

use App\Enums\ServiceType;
use Clickadilla\Money\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'is_enabled',
        'is_refillable',
        'is_limited',
        'sufficient_quantity_percent',
        'max_missing_quantity',
        'min_quantity',
        'max_quantity',
        'type',
    ];

    protected $casts = [
        'price' => MoneyCast::class,
        'is_enabled' => 'boolean',
        'is_refillable' => 'boolean',
        'is_limited' => 'boolean',
        'type' => ServiceType::class,
        'sufficient_quantity_percent' => 'integer',
        'max_missing_quantity' => 'integer',
    ];

    protected $attributes = [
        'is_enabled' => true,
        'is_refillable' => false,
        'is_limited' => false,
    ];

    public function scopeEnabled(Builder $query): Builder
    {
        return $query->where('is_enabled', true);
    }

    public function isRefillable(): bool
    {
        return $this->is_refillable ?? false;
    }

    public function isLimited(): bool
    {
        return $this->is_limited ?? false;
    }
}
