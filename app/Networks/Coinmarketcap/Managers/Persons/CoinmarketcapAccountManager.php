<?php

namespace App\Networks\Coinmarketcap\Managers\Persons;

use App\Enums\AccountStatus;
use App\Managers\BaseAccountManager;
use App\Models\BrowserProfile;
use App\Networks\Coinmarketcap\Models\CoinmarketcapAccount;

class CoinmarketcapAccountManager extends BaseAccountManager
{
    public function create(BrowserProfile $browserProfile): ?CoinmarketcapAccount
    {
        $twitterAccount = new CoinmarketcapAccount();
        $twitterAccount->browserProfile()->associate($browserProfile);
        $twitterAccount->save();

        return $twitterAccount;
    }

    public function registered(CoinmarketcapAccount $account, string $coinmarketcapUsername): void
    {
        $account->coinmarketcap_username = $coinmarketcapUsername;
        $account->status = AccountStatus::registered;
        $account->save();
    }

    public function warmUpComplete(CoinmarketcapAccount $coinmarketcapAccount): void
    {
        ++$coinmarketcapAccount->warmup_count;
        $coinmarketcapAccount->save();
    }
}
