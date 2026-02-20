<?php

namespace App\Networks\Twitch\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class TwitchAction extends TwitchAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'twitch_account_id',
        'should_subscribe',
        'should_comment',
        'options',
        'should_unsubscribe',
        'should_unsubscribe_channels',
    ];

    protected $casts = [
        'should_subscribe' => 'boolean',
        'should_comment' => 'boolean',
        'should_unsubscribe' => 'boolean',
        'should_unsubscribe_channels' => 'array',
    ];

    public function getType(): ActionType
    {
        return ActionType::twitch;
    }
}
