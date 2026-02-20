<?php

namespace App\Managers\ServiceTypes;

use App\Enums\OrderStatus;
use App\Enums\WorkerJobStatus;
use App\Managers\Abstracts\AbstractServiceTypeManager;
use App\Managers\CustomCommentManager;
use App\Managers\OrderManager;
use App\Managers\WorkerJobManager;
use App\Managers\WorkerJobsManager;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\Order;
use App\Models\WorkerJob;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DefaultServiceTypeManager extends AbstractServiceTypeManager
{
    protected const DEFAULT_ORDER_STATUS = OrderStatus::pending;
    protected const PROMOTABLE_ACTIONS_RELATION_NAME = 'promotableActions';
    protected Order $order;
    protected BelongsToMany $actions;

    public function setOrder(Order $order): self
    {
        $this->order = $order;

        return $this;
    }

    public function requiredWorkerJobsQuantity(): int
    {
        return $this->order->quantity
            - $this->order->current_quantity
            + $this->requiredRefillsQuantity()
            - $this->openActionWorkerJobsCount();
    }

    public function generateActions(): void
    {
        $requiredWorkerJobsQuantity = $this->requiredWorkerJobsQuantity();
        if ($requiredWorkerJobsQuantity <= 0) {
            return;
        }

        $accounts = $this->getAllocatableAccounts($requiredWorkerJobsQuantity);

        foreach ($accounts as $account) {
            $this->createAction($account);
        }
    }

    public function removeActions(): void
    {
        app(WorkerJobsManager::class)->cancelMany($this->workerJobIds());
    }

    public function completeAction(AbstractAction $action, ?array $options = null): void
    {
        app(OrderManager::class)->setOrder($this->order)->incrementQuantity();
    }

    public function manageShadowWorkerJob(WorkerJob $workerJob): void
    {
    }

    public function manageOrderOptions(): void
    {
    }

    public function createAction(AbstractAccount $account): void
    {
    }

    public function getAllocatableAccounts(int $limit): Collection
    {
        return app(static::ACCOUNT_CLASS)::query()
            ->whereIn('status', static::ALLOCATABLE_ACCOUNT_STATUSES)
            ->whereDoesntHave(static::PROMOTABLE_ACTIONS_RELATION_NAME, function (Builder $query) {
                $query
                    ->whereHas('orders', function (Builder $query) {
                        $query->where('service_id', $this->order->service_id);
                    })
                    ->whereMorphedTo('promotable', $this->order->promotable)
                    ->whereHas('workerJob', function (Builder $query) {
                        $query->whereIn('status', WorkerJobStatus::activeWithFailed());
                    });
            })
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    public function defaultOrderStatus(): OrderStatus
    {
        return static::DEFAULT_ORDER_STATUS;
    }

    public function check(WorkerJob $workerJob): bool
    {
        return $this->defaultCheck($workerJob);
    }

    protected function anyAccountWithAllocatableStatus(int $limit): Collection
    {
        return app(static::ACCOUNT_CLASS)::query()
            ->whereIn('status', static::ALLOCATABLE_ACCOUNT_STATUSES)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    protected function openActionWorkerJobsCount(): int
    {
        return $this->order
            ->actions()
            ->whereHas('workerJob', function ($query) {
                return $query->whereIn('status', WorkerJobStatus::open());
            })
            ->count();
    }

    protected function randomizeTimeInsideInterval(Carbon $startTime, Carbon $endTime): Carbon
    {
        return $startTime->copy()->addSeconds(
            random_int(0, $startTime->diffInSeconds($endTime))
        );
    }

    protected function orderExecutionDeadline(): Carbon
    {
        return $this->order->created_at->addSeconds(
            ($this->order->quantity - $this->order->current_quantity) * static::EXECUTION_SECONDS_PER_JOB
        );
    }

    protected function selectComment(): ?int
    {
        $orderComments = $this->getComments();
        if ($orderComments) {
            $usedComments = $this->usedComments();
        }

        return collect(array_diff($orderComments ?? [], $usedComments ?? []))->first()
            ?? ($orderComments ? collect($orderComments)->random() : null);
    }

    protected function usedComments(): array
    {
        return $this->order
            ->actions()
            ->whereHas('workerJob', function ($query) {
                return $query->whereIn('status', WorkerJobStatus::active());
            })
            ->pluck('comment_id')
            ->unique()
            ->filter()
            ->values()
            ->all();
    }

    protected function getComments(): array
    {
        return $this->order->comments->pluck('id')->all();
    }

    protected function workerJobIds(): array
    {
        return $this->order
            ->actions()
            ->with('workerJob')
            ->whereHas('workerJob', function ($query) {
                return $query->whereIn('status', WorkerJobStatus::open());
            })
            ->get()
            ->pluck('workerJob.id')
            ->toArray();
    }

    protected function createCustomComments(array $comments): void
    {
        foreach ($comments as $comment) {
            app(CustomCommentManager::class)->create(
                $comment,
                $this->order
            );
        }
    }

    protected function keepWorkingCheck(WorkerJob $workerJob): bool
    {
        $orderStatus = $workerJob->action->orders()->first()->status;
        $workerJobManager = app(WorkerJobManager::class)->setWorkerJob($workerJob);
        if ($orderStatus == OrderStatus::inProcess) {
            $workerJobManager->keepWorking();

            return true;
        }

        $workerJobManager->refresh();
        return false;
    }

    private function defaultCheck(WorkerJob $workerJob): bool
    {
        return match ($workerJob->status) {
            WorkerJobStatus::inProcess => true,
            default => false,
        };
    }

    private function requiredRefillsQuantity(): int
    {
        return $this->order->status == OrderStatus::inRefill
            ? $this->order->refills()->inProgress()->sum(DB::raw('quantity - current_quantity'))
            : 0;
    }
}
