<?php

namespace App\Networks\Yappy\Managers\Promotables;

use App\Networks\Yappy\Models\YappyProfile;
use Clickadilla\LaravelSocialProvider\UrlParsers\Yappy\YappyProfileParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\Yappy\YappyVideoParser;

class YappyManager
{
    protected string $yappyVideoId;
    private string $yappyProfileId;

    public function __construct(
        private readonly YappyVideoParser $yappyVideoParser,
        private readonly YappyProfileParser $yappyProfileParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->yappyVideoId = $this->yappyVideoParser->parseUrl($url);
        $this->yappyProfileId = $this->yappyProfileParser->parseUrl($url);

        return $this;
    }

    protected function yappyProfile(): YappyProfile
    {
        $yappyProfile = YappyProfile::where(['yappy_profile_id' => $this->yappyProfileId])->first();
        if ($yappyProfile) {
            return $yappyProfile;
        }

        $yappyProfile = new YappyProfile();
        $yappyProfile->yappy_profile_id = $this->yappyProfileId;
        $yappyProfile->save();

        return $yappyProfile;
    }
}
