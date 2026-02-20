<?php

namespace App\Networks\Kick\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasNickname;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KickAction extends KickAccountAbstractAction
{
    use HasFactory;
    use HasOrders;
    use HasPromotable;
    use HasComment;
    use HasNickname;

    public $timestamps = false;

    protected $fillable = [
        'kick_account_id',
        'nickname_id',
        'should_subscribe',
        'should_comment',
        'should_watch_seconds',
        'should_like',
        'should_like_quantity',
        'should_unsubscribe',
        'should_unsubscribe_channels',
    ];

    protected $casts = [
        'should_subscribe' => 'boolean',
        'should_comment' => 'boolean',
        'should_like' => 'boolean',
        'should_unsubscribe' => 'boolean',
        'should_unsubscribe_channels' => 'array',
    ];

    public function getType(): ActionType
    {
        return ActionType::kick;
    }
}
