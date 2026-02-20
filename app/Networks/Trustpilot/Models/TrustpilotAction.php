<?php

namespace App\Networks\Trustpilot\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrustpilotAction extends TrustpilotAccountAbstractAction
{
    use HasFactory;
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'trustpilot_account_id',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function getType(): ActionType
    {
        return ActionType::trustpilot;
    }

    public function result(): HasOne
    {
        return $this->hasOne(TrustpilotActionResult::class);
    }
}
