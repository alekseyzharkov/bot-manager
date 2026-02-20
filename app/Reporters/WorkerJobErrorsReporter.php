<?php

namespace App\Reporters;

use App\Models\WorkerJobError;
use Carbon\Carbon;
use Clickadilla\Support\Fluent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * Class WorkerJobsReporter
 *
 * @package App\Reporters
 *
 * @method MorphToMany|HasMany|self actions($value = null)
 * @method array|self workerJobIds($value = null)
 * @method string|self errorMessage($value = null)
 * @method array|self errorMessages($value = null)
 * @method array|self actionTypes($value = null)
 * @method array|self browserProfileIds($value = null)
 * @method Carbon|self laterThen($value = null)
 * @method int|self proxyId($value = null)
 */
class WorkerJobErrorsReporter
{
    use Fluent;

    private $fluentMethods = [
        'actions' => null,
        'workerJobIds' => null,
        'errorMessage' => null,
        'errorMessages' => null,
        'actionTypes' => null,
        'browserProfileIds' => null,
        'laterThen' => null,
        'proxyId' => null,
    ];

    public function builder(): Builder
    {
        return WorkerJobError::query()
            ->when($this->actions(), function (Builder $query, MorphToMany|HasMany $actions) {
                $workerJobErrorIds = $actions
                    ->with('workerJob.errors')
                    ->get()
                    ->pluck('workerJob.errors')
                    ->flatten()
                    ->pluck('id');

                $query->whereIn('id', $workerJobErrorIds);
            })
            ->when($this->actionTypes(), function (Builder $query, array $actionTypes) {
                $query->whereHas('workerJob', function (Builder $query) use ($actionTypes) {
                    $query->whereIn('type', $actionTypes);
                });
            })
            ->when($this->workerJobIds(), function (Builder $query, array $workerJobIds) {
                $query->whereHas('workerJob', function (Builder $query) use ($workerJobIds) {
                    $query->whereIn('id', $workerJobIds);
                });
            })
            ->when($this->browserProfileIds(), function (Builder $query, array $browserProfileIds) {
                $query->whereHas('workerJob', function (Builder $query) use ($browserProfileIds) {
                    $query->whereIn('browser_profile_id', $browserProfileIds);
                });
            })
            ->when($this->proxyId(), function (Builder $query, int $proxyId) {
                $query->where('proxy_id', $proxyId);
            })
            ->when($this->laterThen(), function (Builder $query, Carbon $laterThen) {
                $query->where('created_at', '>', $laterThen);
            })
            ->when($this->errorMessage(), function (Builder $query, string $errorMessage) {
                $query->where('error_message', $errorMessage);
            })
            ->when($this->errorMessages(), function (Builder $query, array $errorMessages) {
                $query->whereIn('error_message', $errorMessages);
            });
    }
}
