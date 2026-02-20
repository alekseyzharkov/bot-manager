<?php

namespace App\Managers;

use App\Managers\Contracts\ServiceTypeContract;
use App\Managers\ServiceTypes\ServiceTypeManager;
use App\Models\Service;

class ServiceManager
{
    private Service $service;

    public function setService(Service $service): self
    {
        $this->service = $service;
        return $this;
    }

    public function serviceTypeManager(): ServiceTypeContract
    {
        return app(ServiceTypeManager::class)
            ->setService($this->service)
            ->driver();
    }

    public function orderCanBeCompleted(int $orderQuantity, int $orderCurrentQuantity): bool
    {
        return
            $orderCurrentQuantity >= (int)($orderQuantity / 100 * $this->service->sufficient_quantity_percent)
            &&
            ($orderQuantity - $orderCurrentQuantity) <= $this->service->max_missing_quantity;
    }
}
