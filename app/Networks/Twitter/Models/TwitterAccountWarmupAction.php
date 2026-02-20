<?php

namespace App\Networks\Twitter\Models;

use App\Enums\ActionType;

class TwitterAccountWarmupAction extends TwitterAccountAbstractAction
{
    protected $fillable = [
        'should_unsubscribe',
        'should_unsubscribe_channels',
        'twitter_account_id',
    ];

    protected $casts = [
        'should_unsubscribe' => 'boolean',
        'should_unsubscribe_channels' => 'array',
    ];

    public function getType(): ActionType
    {
        return ActionType::twitterAccountWarmup;
    }
}
