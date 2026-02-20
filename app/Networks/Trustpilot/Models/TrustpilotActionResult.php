<?php

namespace App\Networks\Trustpilot\Models;

use App\Networks\Trustpilot\Enums\TrustpilotReviewCheckStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrustpilotActionResult extends Model
{
    protected $fillable = [
        'trustpilot_action_id',
        'trustpilot_review_url',
        'checked_at',
        'check_status',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
        'check_status' => TrustpilotReviewCheckStatus::class,
    ];

    protected $attributes = [
        'check_status' => TrustpilotReviewCheckStatus::new,
    ];

    public function trustpilotAction(): BelongsTo
    {
        return $this->belongsTo(TrustpilotAction::class);
    }

    public function isChecking(): bool
    {
        return $this->check_status == TrustpilotReviewCheckStatus::checking;
    }
}
