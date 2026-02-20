<?php

namespace App\Networks\Tripadvisor\Managers\Persons;

use App\Enums\AccountStatus;
use App\Managers\BaseAccountManager;
use App\Models\BrowserProfile;
use App\Networks\Tripadvisor\Models\TripadvisorAccount;

class TripadvisorAccountManager extends BaseAccountManager
{
    public function create(BrowserProfile $browserProfile): ?TripadvisorAccount
    {
        $tripadvisorAccount = new TripadvisorAccount();
        $tripadvisorAccount->browserProfile()->associate($browserProfile);
        $tripadvisorAccount->save();

        return $tripadvisorAccount;
    }

    public function registered(TripadvisorAccount $account): void
    {
        $account->status = AccountStatus::registered;
        $account->save();
    }
}
