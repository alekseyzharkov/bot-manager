<?php

namespace App\Networks\Youtube\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class YoutubeChannel extends Promotable
{
    use HasFactory;

    public $fillable = [
        'youtube_channel_id',
        'custom_url',
        'upload_playlist_id',
    ];

    public function youtubeVideos(): HasMany
    {
        return $this->hasMany(YoutubeVideo::class);
    }

    public function youtubeOrganicWarmupActions(): BelongsToMany
    {
        return $this->belongsToMany(YoutubeOrganicWarmupAction::class);
    }

    public function getVideoInfoAttribute(): array
    {
        return [];
    }
}
