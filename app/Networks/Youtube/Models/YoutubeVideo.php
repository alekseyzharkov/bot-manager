<?php

namespace App\Networks\Youtube\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class YoutubeVideo extends Promotable
{
    use HasFactory;

    protected $fillable = [
        'youtube_video_id',
        'video_info',
        'youtube_channel_id',
    ];

    protected $casts = [
        'video_info' => 'array',
    ];

    public function youtubeChannel(): BelongsTo
    {
        return $this->belongsTo(YoutubeChannel::class);
    }
}
