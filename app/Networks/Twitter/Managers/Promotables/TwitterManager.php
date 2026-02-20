<?php

namespace App\Networks\Twitter\Managers\Promotables;

use App\Networks\Twitter\Models\TwitterChannel;
use Clickadilla\LaravelSocialProvider\UrlParsers\Twitter\TwitterAccountParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\Twitter\TwitterSpaceParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\Twitter\TwitterTweetParser;

class TwitterManager
{
    protected string $twitterTweetId;
    protected string $twitterChannelId;
    protected string $twitterSpaceId;

    public function __construct(
        protected readonly TwitterAccountParser $twitterAccountParser,
        protected readonly TwitterTweetParser $twitterTweetParser,
        protected readonly TwitterSpaceParser $twitterSpaceParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->twitterTweetId = $this->twitterTweetParser->parseUrl($url);
        $this->twitterChannelId = $this->twitterAccountParser->parseUrl($url);
        $this->twitterSpaceId = $this->twitterSpaceParser->parseUrl($url);

        return $this;
    }

    protected function twitterChannel(): TwitterChannel
    {
        $twitterChannel = TwitterChannel::where(['twitter_channel_id' => $this->twitterChannelId])->first();
        if ($twitterChannel) {
            return $twitterChannel;
        }

        $twitterChannel = new TwitterChannel();
        $twitterChannel->twitter_channel_id = $this->twitterChannelId;
        $twitterChannel->save();

        return $twitterChannel;
    }
}
