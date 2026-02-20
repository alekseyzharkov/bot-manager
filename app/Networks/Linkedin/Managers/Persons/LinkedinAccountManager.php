<?php

namespace App\Networks\Linkedin\Managers\Persons;

use App\Enums\AccountStatus;
use App\Managers\BaseAccountManager;
use App\Models\BrowserProfile;
use App\Networks\Linkedin\Models\LinkedinAccount;
use App\Networks\Twitch\Models\TwitchAccount;

class LinkedinAccountManager extends BaseAccountManager
{
    public function create(BrowserProfile $browserProfile): ?LinkedinAccount
    {
        $account = new LinkedinAccount();
        $account->browserProfile()->associate($browserProfile);
        $account->save();

        return $account;
    }

    public function registered(TwitchAccount $twitchAccount): void
    {
        $twitchAccount->registered_at = now();
        $twitchAccount->status = AccountStatus::registered;
        $twitchAccount->save();
    }
}
