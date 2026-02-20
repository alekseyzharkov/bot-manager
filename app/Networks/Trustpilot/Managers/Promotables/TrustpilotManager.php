<?php

namespace App\Networks\Trustpilot\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Trustpilot\Models\TrustpilotCompany;
use Clickadilla\LaravelSocialProvider\UrlParsers\Trustpilot\TrustpilotReviewParser;

class TrustpilotManager implements PromotableManagerContract
{
    protected string $trustpilotCompanyName;

    public function __construct(
        protected readonly TrustpilotReviewParser $trustpilotReviewParser,
    ) {
    }

    public function getPromotable(string $url): TrustpilotCompany
    {
        return $this->setUrl($url)->trustpilotCompany();
    }

    protected function setUrl(string $url): self
    {
        $this->trustpilotCompanyName = $this->trustpilotReviewParser->parseUrl($url);

        return $this;
    }

    protected function trustpilotCompany(): TrustpilotCompany
    {
        $company = TrustpilotCompany::where(['trustpilot_company_name' => $this->trustpilotCompanyName])->first();
        if ($company) {
            return $company;
        }

        $company = new TrustpilotCompany();
        $company->trustpilot_company_name = $this->trustpilotCompanyName;
        $company->save();

        return $company;
    }
}
