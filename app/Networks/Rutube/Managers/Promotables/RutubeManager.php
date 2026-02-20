<?php

namespace App\Networks\Rutube\Managers\Promotables;

use Clickadilla\LaravelSocialProvider\UrlParsers\Rutube\RutubeChannelParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\Rutube\RutubeVideoParser;

class RutubeManager
{
    protected string $rutubeVideoId;
    protected string $rutubeChannelId;

    public function __construct(
        private readonly RutubeChannelParser $rutubeChannelParser,
        private readonly RutubeVideoParser $rutubeVideoParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->rutubeVideoId = $this->rutubeVideoParser->parseUrl($url);
        $this->rutubeChannelId = $this->rutubeChannelParser->parseUrl($url);

        return $this;
    }
}
