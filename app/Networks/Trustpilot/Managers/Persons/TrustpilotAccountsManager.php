<?php

namespace App\Networks\Trustpilot\Managers\Persons;

use App\Models\Promotable;
use App\Networks\Trustpilot\Models\TrustpilotAccount;
use Illuminate\Database\Eloquent\Builder;

class TrustpilotAccountsManager
{
    public function freeForPromotable(Promotable $promotable): TrustpilotAccount
    {
        /** @var TrustpilotAccount $trustpilotAccount */
        $trustpilotAccount = TrustpilotAccount::query()
            ->whereDoesntHave('actions', function (Builder $query) use ($promotable) {
                $query->whereMorphedTo('promotable', $promotable);
            })
            ->first();

        return $trustpilotAccount;
    }
}
