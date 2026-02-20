<?php

namespace App\Reporters;

use App\Enums\ActionType;
use App\Enums\ProxyCategory;
use App\Enums\WorkerJobStatus;
use App\Models\WorkerJob;
use Carbon\Carbon;
use Clickadilla\Support\Fluent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Class WorkerJobQueueReporter
 *
 * @package App\Reporters
 *
 * @method array|self statuses($value = null)
 * @method array|self withoutProfileIds($value = null)
 * @method array|self withoutAndroidAccountIds($value = null)
 * @method array|self actionTypes($value = null)
 * @method proxyCategory|self proxyCategory($value = null)
 */
class WorkerJobQueueReporter
{
    use Fluent;

    private $fluentMethods = [
        'statuses' => null,
        'withoutProfileIds' => null,
        'withoutAndroidAccountIds' => null,
        'actionTypes' => null,
        'proxyCategory' => null,
    ];

    public function builder(): Builder
    {
        return WorkerJob::query()
            ->when($this->statuses(), function (Builder $query, array $statuses) {
                $query->whereIn('status', $statuses);
            })
            ->when($this->withoutProfileIds(), function (Builder $query, array $profileIds) {
                $query->whereNotIn('browser_profile_id', $profileIds);
            })
            ->when($this->withoutAndroidAccountIds(), function (Builder $query, array $androidAccountIds) {
                $query->whereNotIn('android_account_id', $androidAccountIds);
            })
            ->when($this->actionTypes(), function (Builder $query, array $actionTypes) {
                $query->whereIn('action_type', $actionTypes);
            }, function (Builder $query, array $actionTypes) {
                $query->whereIn('action_type', $actionTypes);
            })
            ->when($this->proxyCategory(), function (Builder $query, ProxyCategory $proxyCategory) {
                $query->where('proxy_category', $proxyCategory);
            })
            ->where('planned_at', '<', now());
    }

    public function recentJobsByAction(): Collection
    {
        return DB::table('worker_jobs')
            ->select([
                'action_type',
                'status',
                DB::raw("count(*) as counter"),
                DB::raw("MAX(updated_at) as last_updated"),
            ])
            ->whereIn('status', WorkerJobStatus::open())
            ->groupBy(['action_type', 'status'])
            ->get()
            ->groupBy('action_type')
            ->map(function ($jobActionType) {
                return [
                    'action_type' => ActionType::from($jobActionType->first()->action_type),
                    'new_count' =>
                        $jobActionType->where('status', WorkerJobStatus::new->value)->first()->counter ?? 0,
                    'in_processing_count' =>
                        $jobActionType->whereIn('status', [
                            WorkerJobStatus::inProcess->value,
                            WorkerJobStatus::shadowProcess->value,
                        ])->first()->counter ?? 0,
                    'last_updated_at' => Carbon::parse($jobActionType->max('last_updated')),
                ];
            });
    }
}
