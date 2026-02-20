<?php

namespace App\Networks\Yappy\Managers\Persons;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Managers\BaseAccountManager;
use App\Models\AbstractAccount;
use App\Models\BrowserProfile;
use App\Networks\Yappy\Models\YappyAccount;

class YappyAccountManager extends BaseAccountManager
{
    private const COUNTRY_CODE = CountryCode::ru;

    public function create(BrowserProfile $browserProfile): YappyAccount
    {
        $gender = AbstractAccount::getGender();

        $account = app(YappyPersonGenerator::class)->getPerson(
            self::COUNTRY_CODE,
            $gender
        );

        $yappyAccount = $browserProfile->yappyAccount;
        if (!$yappyAccount) {
            $yappyAccount = new YappyAccount();
            $yappyAccount->first_name = $account->person->firstName;
            $yappyAccount->last_name = $account->person->lastName;
            $yappyAccount->gender = $gender;
            $yappyAccount->date_of_birth = $account->person->dateOfBirth;
            $yappyAccount->browserProfile()->associate($browserProfile);
        }
        $yappyAccount->status = AccountStatus::active;
        $yappyAccount->save();

        return $yappyAccount;
    }
}
