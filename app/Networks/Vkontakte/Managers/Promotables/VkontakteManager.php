<?php

namespace App\Networks\Vkontakte\Managers\Promotables;

use App\Networks\Vkontakte\Models\VkontakteProfile;
use Clickadilla\LaravelSocialProvider\UrlParsers\Vkontakte\VkontakteAccountParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\Vkontakte\VkontaktePostParser;

class VkontakteManager
{
    protected string $vkontaktePostId;
    private string $vkontakteProfileName;

    public function __construct(
        private readonly VkontaktePostParser $vkontaktePostParser,
        private readonly VkontakteAccountParser $vkontakteAccountParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->vkontaktePostId = $this->vkontaktePostParser->parseUrl($url);
        $this->vkontakteProfileName = $this->vkontakteAccountParser->parseUrl($url);

        return $this;
    }

    protected function vkontakteProfile(): VkontakteProfile
    {
        $vkontakteProfile = VkontakteProfile::where(['vkontakte_profile_name' => $this->vkontakteProfileName])->first();
        if ($vkontakteProfile) {
            return $vkontakteProfile;
        }

        $vkontakteProfile = new VkontakteProfile();
        $vkontakteProfile->vkontakte_profile_name = $this->vkontakteProfileName;
        $vkontakteProfile->save();

        return $vkontakteProfile;
    }
}
