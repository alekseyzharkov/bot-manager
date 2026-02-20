<?php

namespace App\Networks\Twitch\Api\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TwitterTweetRetweetsCheckActionResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->resource->id,
            'twitter_channel_id' => $this->resource->promotable->twitterChannel->twitter_channel_id,
            'twitter_tweet_id' => $this->resource->promotable->twitter_tweet_id,
        ];
    }
}
