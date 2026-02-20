<?php

namespace App\Networks\Google\Models;

use App\Enums\ActionType;

class GoogleAccountPrewarmupAction extends GoogleAccountAbstractAction
{
    protected $fillable = [
        'should_open_url',
        'should_search_google',
        'should_search_youtube',
        'should_open_youtube_channel',
    ];

    public function getType(): ActionType
    {
        return ActionType::googleAccountPrewarmup;
    }
}
