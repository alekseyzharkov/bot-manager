<?php

namespace App\Networks\Twitter\Models;

use App\Models\Promotable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TwitterTweet extends Promotable
{
    public $fillable = [
        'twitter_tweet_id',
        'twitter_channel_id',
    ];

    public function twitterChannel(): BelongsTo
    {
        return $this->belongsTo(TwitterChannel::class);
    }
}
