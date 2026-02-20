<?php

namespace App\Models;

use Clickadilla\Money\Casts\MoneyCast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const CREDIT_TRANSACTION_TYPE = 'credit';
    public const DEBIT_TRANSACTION_TYPE = 'debit';

    public const TRANSACTION_TYPES = [
        self::CREDIT_TRANSACTION_TYPE,
        self::DEBIT_TRANSACTION_TYPE,
    ];

    public const ORDER_TYPE = 'order';
    public const CANCEL_ORDER_TYPE = 'cancel_order';

    protected $fillable = [
        'type',
        'transaction_type',
        'order_id',
        'amount',
    ];

    protected $casts = [
        'amount' => MoneyCast::class,
    ];

    public function isDebit(): bool
    {
        return $this->transaction_type === static::DEBIT_TRANSACTION_TYPE;
    }

    public function isCredit(): bool
    {
        return $this->transaction_type === static::CREDIT_TRANSACTION_TYPE;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
