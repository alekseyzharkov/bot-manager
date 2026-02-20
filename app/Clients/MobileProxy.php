<?php

namespace App\Clients;

class MobileProxy
{
    public function __construct(private readonly string $baseUri, private readonly string $apiToken)
    {
    }

    public function getBalance(): array
    {
        return $this->request([
            'command' => 'get_balance',
        ]);
    }

    public function getGeoList(int $proxyId, ?array $geoIds = null): array
    {
        return $this->request([
            'command' => 'get_geo_list',
            'proxy_id' => $proxyId,
            'geoid' => $geoIds ? implode(',', $geoIds) : null,
        ]);
    }

    public function getMyProxy(?int $proxyId = null): array
    {
        return $this->request([
            'command' => 'get_my_proxy',
            'proxy_id' => $proxyId ?? '',
        ]);
    }

    public function getPrices(): array
    {
        return $this->request([
            'command' => 'get_price',
        ]);
    }

    public function changeEquipment(
        int $proxyId,
        int $geoId,
    ): array {
        return $this->request([
            'command' => 'change_equipment',
            'geoid' => $geoId,
            'proxy_id' => $proxyId,
            'add_to_black_list' => 0,
        ]);
    }

    private function request(array $params): array
    {
        $result = file_get_contents($this->baseUri . '?' . http_build_query($params), 0, stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => [
                    "Authorization: Bearer " . $this->apiToken,
                ],
            ],
        ]));

        return json_decode($result, 1);
    }
}
