<?php

namespace App\Networks\Kick\Managers\Promotables;

use App\Networks\Kick\Models\KickChannel;
use Clickadilla\LaravelSocialProvider\UrlParsers\Kick\KickAccountParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\Kick\KickClipParser;

class KickManager
{
    protected string $kickClipId;
    protected string $kickChannelId;

    public function __construct(
        protected readonly KickAccountParser $kickChannelParser,
        protected readonly KickClipParser $kickClipParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->kickClipId = $this->kickClipParser->parseUrl($url);
        $this->kickChannelId = $this->kickChannelParser->parseUrl($url);

        return $this;
    }

    protected function kickChannel(): KickChannel
    {
        $kickChannel = KickChannel::where(['kick_channel_id' => $this->kickChannelId])->first();
        if ($kickChannel) {
            return $kickChannel;
        }

        $kickChannel = new KickChannel();
        $kickChannel->kick_channel_id = $this->kickChannelId;
        $kickChannel->save();

        return $kickChannel;
    }
}
