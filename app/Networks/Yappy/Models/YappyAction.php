<?php

namespace App\Networks\Yappy\Models;

use App\Enums\ActionType;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class YappyAction extends YappyAccountAbstractAction
{
    use HasFactory;
    use HasOrders;
    use HasPromotable;

    public $timestamps = false;

    protected $fillable = [
        'yappy_account_id',
        'should_like',
        'should_subscribe',
    ];

    protected $casts = [
        'should_like' => 'boolean',
        'should_subscribe' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::yappy;
    }
}
