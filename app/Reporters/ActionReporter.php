<?php

namespace App\Reporters;

use App\Enums\WorkerJobStatus;
use App\Models\AbstractAccount;
use App\Models\AbstractAction;
use App\Models\Promotable;
use Carbon\Carbon;
use Clickadilla\Support\Fluent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Class ActionReporter
 *
 * @package App\Reporters
 *
 * @method array|self promotables($value = null)
 * @method Promotable|self promotable($value = null)
 * @method AbstractAccount|self account($value = null)
 * @method Carbon|self withWorkerJobsCompletedBeforeDate($value = null)
 * @method int|self limit($value = null)
 * @method string|self withRelation($value = null)
 */

class ActionReporter
{
    use Fluent;

    private $fluentMethods = [
        'promotables' => null,
        'promotable' => null,
        'account' => null,
        'withWorkerJobsCompletedBeforeDate' => null,
        'limit' => null,
        'withRelation' => null,
    ];

    public function __construct(private readonly AbstractAction $action)
    {
    }

    public function promotableIds(): Collection
    {
        return $this->builder()->get()->pluck('promotable.id');
    }

    public function workerJobIds(): Collection
    {
        return $this->builder()->get()->pluck('workerJob.id');
    }

    public function builder(): Builder
    {
        return $this->action
            ->query()
            ->when($this->promotables(), function (Builder $query, array $promotables) {
                $query->whereHasMorph('promotable', $promotables);
            })
            ->when($this->promotable(), function (Builder $query, Promotable $promotable) {
                $query->whereMorphedTo('promotable', $promotable);
            })
            ->when($this->account(), function (Builder $query, AbstractAccount $account) {
                $query->whereHas('account', function (Builder $query) use ($account) {
                    $query->where('id', $account->id);
                });
            })
            ->when($this->withWorkerJobsCompletedBeforeDate(), function (Builder $query, Carbon $beforeDate) {
                $query->whereHas('workerJob', function (Builder $query) use ($beforeDate) {
                    $query->where('status', WorkerJobStatus::completed)
                        ->where('ended_at', '<', $beforeDate);
                });
            })
            ->when($this->limit(), function (Builder $query, int $limit) {
                $query->take($limit);
            })
            ->when($this->withRelation(), function (Builder $query, string $withRelation) {
                $query->with($withRelation);
            });
    }
}
