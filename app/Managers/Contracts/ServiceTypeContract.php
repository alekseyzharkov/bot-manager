<?php

namespace App\Managers\Contracts;

use App\Enums\OrderStatus;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\Order;
use App\Models\Promotable;
use App\Models\Service;
use App\Models\WorkerJob;

interface ServiceTypeContract
{
    public function setOrder(Order $order): self;

    public function generateActions(): void;

    public function removeActions(): void;

    public function createAction(AbstractAccount $account): void;

    public function completeAction(AbstractAction $action, ?array $options = null): void;

    public function requiredWorkerJobsQuantity(): int;

    public function manageShadowWorkerJob(WorkerJob $workerJob): void;

    public function manageOrderOptions(): void;

    public function defaultOrderStatus(): OrderStatus;

    public function promotableOrderQuantity(Service $service, Promotable $promotable): int;

    public function check(WorkerJob $workerJob): bool;
}
