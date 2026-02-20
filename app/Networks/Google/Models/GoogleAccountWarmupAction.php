<?php

namespace App\Networks\Google\Models;

use App\Enums\ActionType;

class GoogleAccountWarmupAction extends GoogleAccountAbstractAction
{
    protected $casts = [
        'should_unsubscribe_channels' => 'array',
    ];

    public function getType(): ActionType
    {
        return ActionType::googleAccountWarmup;
    }
}
