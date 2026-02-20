<?php

namespace App\Managers;

use App\Clients\MobileProxy;
use App\Exceptions\MobileProxyResponseException;
use App\Jobs\SendSlackMessageJob;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MobileProxyManager
{
    private const MAX_DAYS_BEFORE_PROXY_EXPIRATION = 5;
    private mixed $mobileProxyClient;

    public function __construct()
    {
        $this->mobileProxyClient = app(MobileProxy::class);
    }

    /**
     * @throws MobileProxyResponseException
     */
    public function checkProxiesExpirationsWithBalance(): void
    {
        $actualBalance = $this->getBalance();
        $expiringProxies = $this->getExpiringProxies();
        if ($expiringProxies->isEmpty()) {
            return;
        }

        $requiredBalance = $this->getRequiredBalance($expiringProxies);

        if ($requiredBalance > $actualBalance) {
            SendSlackMessageJob::dispatch(
                "MobileProxy: " . $actualBalance . "₽ may be not enough for " . $expiringProxies->count()
                    . " expiring proxies. At least " . $requiredBalance . "₽ balance required."
            );
        }
    }

    private function getRequiredBalance(Collection $proxies): int
    {
        $prices = $this->getPrices();
        $geoIds = collect(
            $this->mobileProxyClient->getGeoList(0, $proxies->pluck('geoid')->all())
        );

        $minRequiredBalance = $proxies->reduce(function ($amount, $proxy) use ($geoIds, $prices) {
            $proxyGeoId = $geoIds->where('geoid', $proxy['geoid']);
            $proxyIso = $proxyGeoId->first()['iso'];
            $proxyPrice = $this->getMonthPrice($prices, $proxyIso);

            return $amount + $proxyPrice;
        });

        return $minRequiredBalance;
    }

    private function getMonthPrice(Collection $prices, string $iso): int
    {
        return $prices->where('iso', $iso)->where('period', 30)->first()['amount'];
    }

    private function getPrices(): Collection
    {
        $prices = $this->mobileProxyClient->getPrices();
        $status = data_get($prices, 'status');
        if ($status != 'ok') {
            throw new MobileProxyResponseException();
        }

        return collect(data_get($prices, 'price'));
    }

    private function getBalance(): int
    {
        $balanceResult = $this->mobileProxyClient->getBalance();
        $status = data_get($balanceResult, 'status');
        if ($status != 'ok') {
            throw new MobileProxyResponseException();
        }

        return data_get($balanceResult, 'balance');
    }

    private function getExpiringProxies(): Collection
    {
        $expiringProxies = collect($this->mobileProxyClient->getMyProxy())
            ->filter(function (array $proxy) {
                $proxyExpirationDate = Carbon::parse($proxy['proxy_exp']);

                return $proxyExpirationDate->diffInDays(now()) < self::MAX_DAYS_BEFORE_PROXY_EXPIRATION;
            });
        return $expiringProxies;
    }
}
