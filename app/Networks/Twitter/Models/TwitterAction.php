<?php

namespace App\Networks\Twitter\Models;

use App\Enums\ActionType;
use App\Traits\HasComment;
use App\Traits\HasOrders;
use App\Traits\HasPromotable;

class TwitterAction extends TwitterAccountAbstractAction
{
    use HasOrders;
    use HasPromotable;
    use HasComment;

    public $timestamps = false;

    protected $fillable = [
        'twitter_account_id',
        'should_follow',
        'should_retweet',
        'should_like',
        'should_bookmark',
        'should_comment',
        'should_listen_minutes',
        'should_unsubscribe',
        'should_unsubscribe_channels',
    ];

    protected $casts = [
        'should_listen_minutes' => 'int',
        'should_follow' => 'boolean',
        'should_retweet' => 'boolean',
        'should_like' => 'boolean',
        'should_bookmark' => 'boolean',
        'should_comment' => 'boolean',
        'should_unsubscribe' => 'boolean',
        'should_unsubscribe_channels' => 'array',
    ];

    public function getType(): ActionType
    {
        return ActionType::twitter;
    }
}
