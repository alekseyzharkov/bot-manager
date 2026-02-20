<?php

namespace App\Reporters;

use App\Models\Order;
use App\Models\Promotable;
use Carbon\Carbon;
use Clickadilla\Support\Fluent;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class OrdersReporter
 *
 * @package App\Reporters
 *
 * @method array|self statuses($value = null)
 * @method Carbon|self completedAfter($value = null)
 * @method Carbon|self completedBefore($value = null)
 * @method array|self serviceTypes($value = null)
 * @method Promotable|self withPromotable($value = null)
 */
class OrdersReporter
{
    use Fluent;

    private $fluentMethods = [
        'statuses' => null,
        'completedAfter' => null,
        'completedBefore' => null,
        'serviceTypes' => null,
        'withPromotable' => null,
    ];

    public function builder(): Builder
    {
        return Order::query()
            ->when($this->statuses(), function (Builder $query, array $statuses) {
                $query->whereIn('status', $statuses);
            })
            ->when($this->completedAfter(), function (Builder $query, Carbon $date) {
                $query->where('completed_at', '>', $date);
            })
            ->when($this->completedBefore(), function (Builder $query, Carbon $date) {
                $query->where('completed_at', '<', $date);
            })
            ->when($this->serviceTypes(), function (Builder $query, array $serviceTypes) {
                $query->whereHas('service', function (Builder $query) use ($serviceTypes) {
                    $query->whereIn('type', $serviceTypes);
                });
            })
            ->when($this->withPromotable(), function (Builder $query, Promotable $promotable) {
                $query->whereMorphedTo('promotable', $promotable);
            });
    }
}
