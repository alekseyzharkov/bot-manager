<?php

namespace App\Networks\Twitch\Managers\Promotables;

use App\Networks\Twitch\Models\TwitchChannel;
use Clickadilla\LaravelSocialProvider\UrlParsers\Twitch\TwitchAccountParser;

class TwitchManager
{
    protected string $twitchChannelId;

    public function __construct(
        protected readonly TwitchAccountParser $twitchAccountParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->twitchChannelId = $this->twitchAccountParser->parseUrl($url);

        return $this;
    }

    protected function twitchChannel(): TwitchChannel
    {
        $twitchChannel = TwitchChannel::where(['twitch_channel_id' => $this->twitchChannelId])->first();
        if ($twitchChannel) {
            return $twitchChannel;
        }

        $twitchChannel = new TwitchChannel();
        $twitchChannel->twitch_channel_id = $this->twitchChannelId;
        $twitchChannel->save();

        return $twitchChannel;
    }
}
