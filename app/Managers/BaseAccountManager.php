<?php

namespace App\Managers;

use App\Enums\AccountStatus;
use App\Events\AccountBanned;
use App\Events\AccountFrozen;
use App\Models\AbstractAccount;
use Illuminate\Support\Str;
use OTPHP\TOTP;

class BaseAccountManager
{
    public function ban(AbstractAccount $account): void
    {
        $account->status = AccountStatus::banned;
        $account->save();

        event(new AccountBanned($account));
    }

    public function freeze(AbstractAccount $account): void
    {
        $account->status = AccountStatus::frozen;
        $account->save();

        event(new AccountFrozen($account));
    }

    public function registrationFailed(AbstractAccount $account): void
    {
        $account->status = AccountStatus::registrationFailed;
        $account->save();
    }

    public function setUnauthorized(AbstractAccount $account): bool
    {
        if ($account->status != AccountStatus::unauthorized) {
            $account->status = AccountStatus::unauthorized;
            $account->save();

            return true;
        }
        return false;
    }

    public function refreshAccountData(AbstractAccount $account): bool
    {
        $newAccount = $this->getPerson();

        $freeEmail = $this->freeEmail();
        if (!$freeEmail) {
            return false;
        }

        $account->username = $newAccount->username;
        $account->date_of_birth = $newAccount->person->dateOfBirth;
        $account->password = $newAccount->password;
        $account->email()->associate($freeEmail);
        $account->save();

        return true;
    }

    public function enableOtp(AbstractAccount $account, $secret): string
    {
        $secret = Str::replace(' ', '', $secret);

        $account->otp_secret = $secret;
        $account->save();

        return $this->getOtp($account);
    }

    public function getOtp(AbstractAccount $account): string
    {
        $otp = TOTP::create($account->otp_secret);

        return $otp->now();
    }
}
