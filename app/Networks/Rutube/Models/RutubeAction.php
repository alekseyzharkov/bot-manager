<?php

namespace App\Networks\Rutube\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class RutubeAction extends RutubeAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'rutube_account_id',
        'should_subscribe',
        'should_like',
        'should_top',
        'should_comment',
    ];

    protected $casts = [
        'should_subscribe' => 'boolean',
        'should_like' => 'boolean',
        'should_top' => 'boolean',
        'should_comment' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::rutube;
    }
}
