<?php

namespace App\Reporters;

use App\Models\BrowserProfile;
use Clickadilla\Support\Fluent;
use Illuminate\Contracts\Database\Eloquent\Builder;

/**
 * Class BrowserProfilesReporter
 *
 * @package App\Reporters
 *
 * @method array|self withGoogleAccountStatuses($value = null)
 * @method array|self withAndroidAccountStatuses($value = null)
 * @method array|self withVkontakteAccountStatuses($value = null)
 * @method string|self withoutRelation($value = null)
 * @method array|self statuses($value = null)
 */
class BrowserProfilesReporter
{
    use Fluent;

    private $fluentMethods = [
        'withoutRelation' => null,
        'withGoogleAccountStatuses' => null,
        'withAndroidAccountStatuses' => null,
        'withVkontakteAccountStatuses' => null,
        'statuses' => null,
    ];

    public function builder(): Builder
    {
        return BrowserProfile::query()
            ->when($this->withoutRelation(), function (Builder $query, string $withoutRelation) {
                $query->whereDoesntHave($withoutRelation);
            })
            ->when($this->withGoogleAccountStatuses(), function (Builder $query, array $withGoogleAccountStatuses) {
                $query->whereHas('googleAccount', function (Builder $query) use ($withGoogleAccountStatuses) {
                    $query->whereIn('status', $withGoogleAccountStatuses);
                });
            })
            ->when(
                $this->withVkontakteAccountStatuses(),
                function (Builder $query, array $withVkontakteAccountStatuses) {
                    $query->whereHas('vkontakteAccount', function (Builder $query) use ($withVkontakteAccountStatuses) {
                        $query->whereIn('status', $withVkontakteAccountStatuses);
                    });
                }
            )
            ->when(
                $this->withAndroidAccountStatuses(),
                function (Builder $query, array $withAndroidAccountStatuses) {
                    $query->whereHas('androidAccount', function (Builder $query) use ($withAndroidAccountStatuses) {
                        $query->whereIn('status', $withAndroidAccountStatuses);
                    });
                }
            )
            ->when($this->statuses(), function (Builder $query, array $statuses) {
                $query->whereIn('status', $statuses);
            });
    }
}
