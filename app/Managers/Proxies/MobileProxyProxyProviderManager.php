<?php

namespace App\Managers\Proxies;

use App\Clients\MobileProxy;
use App\Enums\ProxyCategory;
use App\Enums\ProxyProvider;
use App\Enums\ProxyStatus;
use App\Enums\ProxyType;
use App\Exceptions\MobileProxyClientException;
use App\Managers\Abstracts\AbstractProxyProviderManager;
use App\Managers\Contracts\ProxyProviderContract;
use App\Models\Proxy;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class MobileProxyProxyProviderManager extends AbstractProxyProviderManager implements ProxyProviderContract
{
    public const EQUIPMENT_CHANGE_INTERVAL_HOURS = 1;
    private const PROXY_CONNECTION_TIMEOUT = 20;
    private const PROXY_RESPONSE_TIMEOUT = 40;
    private const MOBILEPROXY_COUNTRY_CODE_RUSSIA = 1;

    private MobileProxy $proxyClient;

    public function __construct(Proxy $proxy)
    {
        parent::__construct($proxy);

        $this->proxyClient = app(MobileProxy::class);
    }

    /**
     * @throws MobileProxyClientException
     */
    public function reset(): ?array
    {
        return $this->resetProxy();
    }

    public function unstuck(): void
    {
        $equipmentChanged = $this->changeEquipment();
        if (!$equipmentChanged) {
            return;
        }

        $this->updateExternalData('equipment_changed_at', now()->toDateTimeString());
        $this->proxy->save();
    }

    public function refreshExternalData()
    {
        Proxy::query()
            ->where('provider', ProxyProvider::mobileProxy)
            ->update(['status' => ProxyStatus::frozen]);

        $mobileProxies = $this->proxyClient->getMyProxy();

        foreach ($mobileProxies as $mobileProxy) {
            $mobileProxyCategory = $mobileProxy['id_country'] == self::MOBILEPROXY_COUNTRY_CODE_RUSSIA
                ? ProxyCategory::mobileRussian
                : ProxyCategory::mobileForeign;

            /** @var Proxy $proxy */
            $proxy = Proxy::query()
                ->firstOrCreate([
                    'provider' => ProxyProvider::mobileProxy,
                    'host' => $mobileProxy['proxy_independent_http_hostname'],
                    'port' => $mobileProxy['proxy_independent_port'],
                ], [
                    'category' => $mobileProxyCategory,
                    'type' => ProxyType::http,
                    'status' => ProxyStatus::active,
                    'login' => $mobileProxy['proxy_login'],
                    'password' => $mobileProxy['proxy_pass'],
                ]);

            $this->proxy = $proxy;
            $this->proxy->login = $mobileProxy['proxy_login'];
            $this->proxy->password = $mobileProxy['proxy_pass'];
            $this->proxy->status = ProxyStatus::active;
            $this->proxy->category = $mobileProxyCategory;
            $this->updateExternalData('proxy_id', $mobileProxy['proxy_id']);
            $this->updateExternalData('proxy_change_ip_url', $mobileProxy['proxy_change_ip_url']);
            $this->proxy->save();
        }
    }

    public function updateExternalData($name, $value): void
    {
        $externalData = collect($this->proxy->external_data);
        $externalData->put($name, $value);
        $this->proxy->external_data = $externalData;
    }

    /**
     * @throws MobileProxyClientException
     */
    private function changeEquipment(): bool
    {
        if ($this->equipmentChangeIsNotAllowed()) {
            return false;
        }

        $mobileProxyId = data_get($this->proxy->external_data, 'proxy_id');
        if (!$mobileProxyId) {
            throw new MobileProxyClientException();
        }

        $suitableGeoId = $this->proxySuitableGeoId($mobileProxyId);
        if ($suitableGeoId->isEmpty()) {
            return false;
        }

        $result = $this->proxyClient->changeEquipment($mobileProxyId, $suitableGeoId['geoid']);
        if (data_get($result, 'error')) {
            return false;
        }

        return true;
    }

    private function proxySuitableGeoId(int $mobileProxyId): Collection
    {
        $proxyInfo = $this->proxyClient->getMyProxy($mobileProxyId);
        $proxyGeoId = data_get($proxyInfo[0], 'geoid');

        $proxyGeoIds = collect($this->proxyClient->getGeoList($mobileProxyId));

        $proxyGeoInfo = $proxyGeoIds->keyBy('geoid')->get($proxyGeoId);
        $proxyIso = data_get($proxyGeoInfo, 'iso');
        $proxyCityId = data_get($proxyGeoInfo, 'id_city');

        $firstMostFreeProxy = $proxyGeoIds->filter(function ($item) use ($proxyIso, $proxyCityId, $proxyGeoId) {
            return $item['iso'] == $proxyIso
                && $item['id_city'] == $proxyCityId
                && (int)$item['count_free'] > 0
                && (int)$item['geoid'] != (int)$proxyGeoId;
        })
            ->sortByDesc(function ($item) {
                return $item['count_free'];
            })
            ->first();

        return collect($firstMostFreeProxy);
    }

    /**
     * @throws MobileProxyClientException
     */
    private function resetProxy(): ?array
    {
        $url = $this->parseUrl();

        return Http::connectTimeout(self::PROXY_CONNECTION_TIMEOUT)
            ->timeout(self::PROXY_RESPONSE_TIMEOUT)
            ->get(
                $url['scheme'] . '://' . $url['host'] . $url['path'],
                array_merge($url['query'], ['format' => 'json'])
            )
            ->json();
    }

    /**
     * @throws MobileProxyClientException
     */
    private function parseUrl(): array
    {
        $url = parse_url(data_get($this->proxy->external_data, 'proxy_change_ip_url', ''));
        if ($url['path'] == "") {
            throw new MobileProxyClientException();
        }

        parse_str($url['query'], $url['query']);

        return $url;
    }

    private function equipmentChangeIsNotAllowed(): bool
    {
        $geoidChangedAt = data_get($this->proxy->external_data, 'equipment_changed_at');

        return $geoidChangedAt
            && now()->diffInHours(Carbon::parse($geoidChangedAt)) < self::EQUIPMENT_CHANGE_INTERVAL_HOURS;
    }
}
