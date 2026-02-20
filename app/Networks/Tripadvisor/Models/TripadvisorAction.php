<?php

namespace App\Networks\Tripadvisor\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class TripadvisorAction extends TripadvisorAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'tripadvisor_account_id',
        'should_comment',
    ];

    protected $casts = [
        'should_comment' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::tripadvisor;
    }
}
