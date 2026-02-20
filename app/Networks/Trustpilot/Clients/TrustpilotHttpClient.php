<?php

namespace App\Networks\Trustpilot\Clients;

use App\Models\Proxy;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class TrustpilotHttpClient extends Http
{
    private array $proxyOptions = [];

    public function setProxy(Proxy $proxy): self
    {
        $this->proxyOptions = [
            'proxy' => $this->proxyUrl($proxy),
        ];

        return $this;
    }

    public function getResponse(string $url): Response
    {
        return self::withOptions(array_merge(
            $this->proxyOptions,
            [
                'allow_redirects' => [
                    'track_redirects' => true,
                ],
            ]
        ))->get($url);
    }

    private function proxyUrl(Proxy $proxy): string
    {
        return sprintf(
            '%s:%s@%s:%s',
            $proxy->login,
            $proxy->password,
            $proxy->host,
            $proxy->port
        );
    }
}
