<?php

namespace App\Networks\Tripadvisor\Managers\Promotables;

use App\Managers\Contracts\PromotableManagerContract;
use App\Networks\Tripadvisor\Models\TripadvisorUrl;
use Clickadilla\LaravelSocialProvider\UrlParsers\Tripadvisor\TripadvisorUrlParser;

class TripadvisorManager implements PromotableManagerContract
{
    protected string $tripadvisorUrl;

    public function __construct(
        protected readonly TripadvisorUrlParser $tripadvisorUrlParser,
    ) {
    }

    public function getPromotable(string $url): TripadvisorUrl
    {
        return $this->setUrl($url)->tripadvisorUrl();
    }

    protected function setUrl(string $url): self
    {
        $this->tripadvisorUrl = $this->tripadvisorUrlParser->parseUrl($url);

        return $this;
    }

    private function tripadvisorUrl(): TripadvisorUrl
    {
        $company = TripadvisorUrl::where(['url' => $this->tripadvisorUrl])->first();
        if ($company) {
            return $company;
        }

        $company = new TripadvisorUrl();
        $company->url = $this->tripadvisorUrl;
        $company->save();

        return $company;
    }
}
