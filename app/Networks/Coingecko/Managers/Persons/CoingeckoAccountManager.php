<?php

namespace App\Networks\Coingecko\Managers\Persons;

use App\Enums\AccountStatus;
use App\Managers\BaseAccountManager;
use App\Models\BrowserProfile;
use App\Networks\Coingecko\Models\CoingeckoAccount;

class CoingeckoAccountManager extends BaseAccountManager
{
    public function create(BrowserProfile $browserProfile): ?CoingeckoAccount
    {
        $coingeckoAccount = new CoingeckoAccount();
        $coingeckoAccount->browserProfile()->associate($browserProfile);
        $coingeckoAccount->save();

        return $coingeckoAccount;
    }

    public function registered(CoingeckoAccount $account): void
    {
        $account->status = AccountStatus::registered;
        $account->save();
    }

    public function warmUpComplete(CoingeckoAccount $coingeckoAccount): void
    {
        ++$coingeckoAccount->warmup_count;
        $coingeckoAccount->save();
    }
}
