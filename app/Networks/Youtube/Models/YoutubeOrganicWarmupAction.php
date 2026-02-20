<?php

namespace App\Networks\Youtube\Models;

use App\Enums\ActionType;
use App\Networks\Google\Models\GoogleAccountAbstractAction;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class YoutubeOrganicWarmupAction extends GoogleAccountAbstractAction
{
    protected $casts = [
        'should_unsubscribe_channels' => 'array',
    ];

    public function getType(): ActionType
    {
        return ActionType::youtubeOrganicWarmup;
    }

    public function youtubeChannels(): BelongsToMany
    {
        return $this->belongsToMany(YoutubeChannel::class);
    }
}
