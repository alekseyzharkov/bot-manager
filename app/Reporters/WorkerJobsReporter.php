<?php

namespace App\Reporters;

use App\Enums\PromotableType;
use App\Managers\WorkerJobManager;
use App\Models\AbstractAccount;
use App\Models\Promotable;
use App\Models\WorkerJob;
use Carbon\Carbon;
use Clickadilla\Support\Fluent;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class WorkerJobsReporter
 *
 * @package App\Reporters
 *
 * @method array|self statuses($value = null)
 * @method array|self actionTypes($value = null)
 * @method Promotable|self actionTypePromotable($value = null)
 * @method AbstractAccount|self actionAccount($value = null)
 * @method Carbon|self plannedBefore($value = null)
 */
class WorkerJobsReporter
{
    use Fluent;

    private $fluentMethods = [
        'statuses' => null,
        'actionTypes' => null,
        'actionAccount' => null,
        'actionTypePromotable' => null,
        'plannedBefore' => null,
    ];

    public function builder(): Builder
    {
        return WorkerJob::query()
            ->when($this->statuses(), function (Builder $query, array $statuses) {
                $query->whereIn('status', $statuses);
            })
            ->when($this->actionAccount(), function (Builder $query, AbstractAccount $account) {
                $query->whereHasMorph(
                    'action',
                    WorkerJobManager::ACCOUNT_ACTION_CLASSES[get_class($account)],
                    function (Builder $query) use ($account) {
                        return $query->whereHas('account', function ($query) use ($account) {
                            return $query->where('id', $account->id);
                        });
                    }
                );
            })
            ->when($this->actionTypes(), function (Builder $query, array $actionTypes) {
                $query->whereHasMorph('action', $actionTypes, function (Builder $query) {
                    return $query
                        ->when(
                            $this->actionTypePromotable(),
                            function (Builder $query, Promotable $actionTypePromotable) {
                                $query->whereHasMorph(
                                    'promotable',
                                    [PromotableType::morphClass($actionTypePromotable)],
                                    function ($query) use ($actionTypePromotable) {
                                        return $query->where('id', $actionTypePromotable->id);
                                    }
                                );
                            }
                        );
                });
            })
            ->when($this->plannedBefore(), function (Builder $query, Carbon $plannedBefore) {
                $query->where('planned_at', '<', $plannedBefore);
            });
    }
}
