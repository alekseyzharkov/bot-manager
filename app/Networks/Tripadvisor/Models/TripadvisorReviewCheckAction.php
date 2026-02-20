<?php

namespace App\Networks\Tripadvisor\Models;

use App\Enums\ActionType;
use App\Models\Order;
use App\Networks\Tripadvisor\Enums\TripadvisorReviewCheckStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripadvisorReviewCheckAction extends TripadvisorAccountAbstractAction
{
    public $timestamps = false;

    protected $fillable = [
        'tripadvisor_review_url',
        'tripadvisor_account_id',
        'tripadvisor_action_id',
        'order_id',
        'check_status',
        'checked_at',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
        'check_status' => TripadvisorReviewCheckStatus::class,
    ];

    protected $attributes = [
        'check_status' => TripadvisorReviewCheckStatus::new,
    ];

    public function getType(): ActionType
    {
        return ActionType::tripadvisorReviewCheck;
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function tripadvisorAction(): BelongsTo
    {
        return $this->belongsTo(TripadvisorAction::class);
    }
}
