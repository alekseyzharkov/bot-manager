<?php

namespace App\Networks\GooglePlay\Models;

use App\Enums\ActionType;
use App\Networks\Google\Models\GoogleAccountAbstractAction;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class GooglePlayAction extends GoogleAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'android_account_id',
        'google_account_id',
        'should_comment',
    ];

    protected $casts = [
        'should_comment' => 'boolean',
    ];

    public function getType(): ActionType
    {
        return ActionType::googlePlay;
    }
}
