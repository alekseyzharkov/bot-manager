<?php

namespace App\Networks\Twitter\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Twitter\Models\TwitterTweet;

class TwitterTweetManager extends TwitterManager implements PromotableManagerContract
{
    public function getPromotable(string $url): TwitterTweet
    {
        return $this->setUrl($url)->twitterTweet();
    }

    private function twitterTweet(): TwitterTweet
    {
        $twitterTweet = TwitterTweet::where(['twitter_tweet_id' => $this->twitterTweetId])->first();
        if ($twitterTweet) {
            return $twitterTweet;
        }

        $twitterTweet = new TwitterTweet();
        $twitterTweet->twitter_tweet_id = $this->twitterTweetId;
        $twitterTweet->twitterChannel()->associate($this->twitterChannel());
        $twitterTweet->save();

        return $twitterTweet;
    }
}
