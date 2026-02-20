<?php

namespace App\Networks\Linkedin\Managers\Promotables;

use App\Networks\Linkedin\Models\LinkedinCompany;
use App\Networks\Linkedin\Models\LinkedinPost;
use App\Networks\Linkedin\Models\LinkedinProfile;
use Clickadilla\LaravelSocialProvider\UrlParsers\LinkedIn\LinkedInAccountParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\LinkedIn\LinkedInCompanyParser;
use Clickadilla\LaravelSocialProvider\UrlParsers\LinkedIn\LinkedInPostParser;

class LinkedinManager
{
    protected string $linkedinCompanyId;
    protected string $linkedinProfileId;
    protected string $linkedinPostId;

    public function __construct(
        protected readonly LinkedInCompanyParser $linkedinCompanyParser,
        protected readonly LinkedInAccountParser $linkedinAccountParser,
        protected readonly LinkedInPostParser $linkedinPostParser,
    ) {
    }

    protected function setUrl(string $url): self
    {
        $this->linkedinCompanyId = $this->linkedinCompanyParser->parseUrl($url);
        $this->linkedinProfileId = $this->linkedinAccountParser->parseUrl($url);
        $this->linkedinPostId = $this->linkedinPostParser->parseUrl($url);

        return $this;
    }

    protected function linkedinCompany(): LinkedinCompany
    {
        $linkedinCompany = LinkedinCompany::where(['linkedin_company_id' => $this->linkedinCompanyId])->first();
        if ($linkedinCompany) {
            return $linkedinCompany;
        }

        $linkedinCompany = new LinkedinCompany();
        $linkedinCompany->linkedin_company_id = $this->linkedinCompanyId;
        $linkedinCompany->save();

        return $linkedinCompany;
    }

    protected function linkedinProfile(): LinkedinProfile
    {
        $linkedinProfile = LinkedinProfile::where(['linkedin_profile_id' => $this->linkedinProfileId])->first();
        if ($linkedinProfile) {
            return $linkedinProfile;
        }

        $linkedinProfile = new LinkedinProfile();
        $linkedinProfile->linkedin_profile_id = $this->linkedinProfileId;
        $linkedinProfile->save();

        return $linkedinProfile;
    }

    protected function linkedinPost(): LinkedinPost
    {
        $linkedinPost = LinkedinPost::where(['linkedin_post_id' => $this->linkedinPostId])->first();
        if ($linkedinPost) {
            return $linkedinPost;
        }

        $linkedinPost = new LinkedinPost();
        $linkedinPost->linkedin_post_id = $this->linkedinPostId;
        $linkedinPost->save();

        return $linkedinPost;
    }
}
