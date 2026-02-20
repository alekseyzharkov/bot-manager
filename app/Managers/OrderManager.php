<?php

namespace App\Managers;

use App\Enums\OrderCancelReason;
use App\Enums\OrderRefillStatus;
use App\Enums\OrderStatus;
use App\Enums\WorkerJobStatus;
use App\Exceptions\PromotableLimitsExceededException;
use App\Managers\Contracts\ServiceTypeContract;
use App\Managers\Promotables\PromotableManager;
use App\Managers\Structures\NewOrder;
use App\Models\Order;
use App\Models\Promotable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Money\Money;
use Throwable;

class OrderManager
{
    public function __construct(
        private readonly PaymentManager $paymentManager,
        private Order $order,
    ) {
    }

    public function setOrder(Order $order): self
    {
        $this->order = $order;

        return $this;
    }

    public function create(NewOrder $newOrder): Order
    {
        try {
            DB::beginTransaction();

            $promotable = $this->getPromotable($newOrder);
            if ($newOrder->service->isLimited()) {
                $this->checkPromotableLimits($newOrder, $promotable);
            }

            $this->order->url = $newOrder->url;
            $this->order->quantity = $newOrder->quantity;
            $this->order->price = $newOrder->service->price;
            $this->order->options = $newOrder->options;
            $this->order->user()->associate($newOrder->user);
            $this->order->service()->associate($newOrder->service);
            $this->order->status = $this->serviceManager()->defaultOrderStatus();
            $this->order->promotable()->associate($promotable);
            $this->order->saveOrFail();

            $this->paymentManager->createOrderPayment($this->order->user, $this->order, $this->cost());

            $this->serviceManager()->manageOrderOptions();

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();

            throw $exception;
        }

        return $this->order;
    }

    public function incrementQuantity(int $increment = 1): void
    {
        switch ($this->order->status) {
            case OrderStatus::inRefill:
                $this->incrementInRefill($increment);
                break;

            case OrderStatus::inProcess:
                $this->incrementInProgress($increment);
                break;
        }
    }

    public function finishWithQuantity(int $finalQuantity, ?OrderStatus $status = null): void
    {
        DB::transaction(function () use ($finalQuantity, $status) {
            if ($this->order->isOpen()) {
                $this->order->current_quantity = $finalQuantity;
                $this->order->status = $status ?? $this->resultStatus();
                $this->order->completed_at = $this->order->completed_at ?: now();
                $this->order->save();

                app(OrderRefillsManager::class)->refillsCancel($this->order);

                $this->paymentManager->createCancelPayment($this->order->user, $this->order, $this->remainedCost());
            }
        });

        $this->removeRemainingActions();
    }

    public function cancel(OrderCancelReason $reason): void
    {
        DB::transaction(function () use ($reason) {
            if ($this->order->isOpen()) {
                $this->order->status = $this->resultStatus();
                $this->order->cancel_reason = $reason;
                $this->order->save();

                app(OrderRefillsManager::class)->refillsCancel($this->order);

                $this->paymentManager->createCancelPayment($this->order->user, $this->order, $this->remainedCost());
            }
        });

        $this->removeRemainingActions();
    }

    public function charge(): Money
    {
        return $this->paymentManager->paymentReporter->orderSpent($this->order)->amount;
    }

    public function saveStartCount(int $startCount): void
    {
        if (is_null($this->order->start_count)) {
            $this->order->start_count = $startCount;
            $this->order->save();
        }
    }

    public function setStatus(OrderStatus $newStatus): void
    {
        $this->order->status = $newStatus;
        $this->order->save();
    }

    public function generateActions(): void
    {
        app(ServiceManager::class)
            ->setService($this->order->service)
            ->serviceTypeManager()
            ->setOrder($this->order)
            ->generateActions();
    }

    public function pauseWithStatus(OrderStatus $status): void
    {
        $this->setStatus($status);
        app(WorkerJobsManager::class)->pauseMany($this->orderWorkerJobIds(WorkerJobStatus::open()));
    }

    public function unPause(): void
    {
        $orderCurrentQuantity = count($this->orderWorkerJobIds([WorkerJobStatus::completed]));
        if ($this->order->current_quantity < $orderCurrentQuantity) {
            $this->incrementQuantity($orderCurrentQuantity - $this->order->current_quantity);
        }

        if ($this->order->status == OrderStatus::completed) {
            return;
        }

        app(WorkerJobErrorsManager::class)->removeErrors($this->orderWorkerJobIds());

        app(ServiceManager::class)
            ->setService($this->order->service)
            ->serviceTypeManager()
            ->setOrder($this->order)
            ->removeActions();

        $this->setStatus(OrderStatus::inProcess);
    }

    public function refill(int $refillQuantity): void
    {
        if ($this->order->status === OrderStatus::inRefill) {
            return;
        }

        $this->order->refills()->create([
            'quantity' => $refillQuantity,
        ]);
        $this->order->status = OrderStatus::inRefill;
        $this->order->save();
    }

    public function nonrefillable(): void
    {
        $this->setStatus(OrderStatus::nonrefillable);
    }

    private function getPromotable(NewOrder $newOrder): ?Promotable
    {
        return app(PromotableManager::class)
            ->setService($newOrder->service)
            ->getPromotable($newOrder->url);
    }

    private function checkPromotableLimits(NewOrder $newOrder, Promotable $promotable): void
    {
        $promotableQuantity = $this->promotableOrderQuantity($newOrder, $promotable);
        $serviceMaxQuantity = $newOrder->service->max_quantity;
        $promotableAllowedQuantity = $serviceMaxQuantity - ($promotableQuantity + $newOrder->quantity);
        if ($promotableAllowedQuantity < 0) {
            throw new PromotableLimitsExceededException(
                $serviceMaxQuantity - $promotableQuantity
            );
        }
    }

    private function promotableOrderQuantity(NewOrder $newOrder, Promotable $promotable): int
    {
        return app(ServiceManager::class)
            ->setService($newOrder->service)
            ->serviceTypeManager()
            ->promotableOrderQuantity($newOrder->service, $promotable);
    }

    private function orderWorkerJobIds(?array $statuses = null): array
    {
        return $this->order
            ->actions()
            ->with('workerJob')
            ->when($statuses, function (Builder $query, array $statuses) {
                $query->whereHas('workerJob', function (Builder $query) use ($statuses) {
                    $query->whereIn('status', $statuses);
                });
            })
            ->get()
            ->pluck('workerjob.id')
            ->all();
    }

    private function cost(): Money
    {
        return $this->order->price->multiply((string)($this->order->quantity / Order::DEFAULT_PRICING_PER));
    }

    private function remainedCost(): Money
    {
        return $this->order->price->multiply($this->remainQuantity() / Order::DEFAULT_PRICING_PER);
    }

    private function remainQuantity(): int
    {
        $remainQuantity = $this->order->quantity - $this->order->current_quantity;

        return ($remainQuantity > 0) ? $remainQuantity : 0;
    }

    private function removeRemainingActions(): void
    {
        $this->serviceManager()->removeActions();
    }

    private function serviceManager(): ServiceTypeContract
    {
        return app(ServiceManager::class)
            ->setService($this->order->service)
            ->serviceTypeManager()
            ->setOrder($this->order);
    }

    private function resultStatus(): OrderStatus
    {
        if ($this->order->current_quantity >= $this->order->quantity) {
            return OrderStatus::completed;
        }

        if ($this->order->current_quantity > 0) {
            return OrderStatus::partial;
        }

        return OrderStatus::canceled;
    }

    private function incrementInProgress(int $increment): void
    {
        $this->order->current_quantity += $increment;
        if ($this->orderCanBeCompleted()) {
            $this->order->status = OrderStatus::completed;
            $this->order->completed_at = $this->order->completed_at ?: now();
            if ($this->order->service->isRefillable()) {
                $this->order->current_quantity = $this->order->quantity;
            }

            $this->removeRemainingActions();
        }
        $this->order->save();
    }

    private function incrementInRefill(int $increment): void
    {
        $refill = $this->order->refills()->inProgress()->first();
        $refill->current_quantity += $increment;
        if ($refill->current_quantity >= $refill->quantity) {
            $refill->status = OrderRefillStatus::completed;
            $this->order->status = OrderStatus::completed;

            $this->removeRemainingActions();
        }

        $refill->save();
        $this->order->save();
    }

    private function orderCanBeCompleted(): bool
    {
        if ($this->order->service->isRefillable()) {
            return app(ServiceManager::class)
                ->setService($this->order->service)
                ->orderCanBeCompleted(
                    orderQuantity: $this->order->quantity,
                    orderCurrentQuantity: $this->order->current_quantity
                );
        };

        return $this->order->current_quantity >= $this->order->quantity;
    }
}
