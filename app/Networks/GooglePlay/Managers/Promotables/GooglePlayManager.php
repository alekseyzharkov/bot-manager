<?php

namespace App\Networks\GooglePlay\Managers\Promotables;

use Clickadilla\LaravelSocialProvider\UrlParsers\GooglePlay\GooglePlayApplicationParser;

class GooglePlayManager
{
    protected string $googlePlayApplication;

    public function __construct(
        protected readonly GooglePlayApplicationParser $googlePlayApplicationParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->googlePlayApplication = $this->googlePlayApplicationParser->parseUrl($url);

        return $this;
    }
}
