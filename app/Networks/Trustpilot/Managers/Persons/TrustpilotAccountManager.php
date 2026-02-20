<?php

namespace App\Networks\Trustpilot\Managers\Persons;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Managers\BaseAccountManager;
use App\Managers\EmailManager;
use App\Models\AbstractAccount;
use App\Models\BrowserProfile;
use App\Models\Email;
use App\Networks\Trustpilot\Models\TrustpilotAccount;

class TrustpilotAccountManager extends BaseAccountManager
{
    private const COUNTRY_CODE = CountryCode::en;

    public function create(BrowserProfile $browserProfile): ?TrustpilotAccount
    {
        $gender = AbstractAccount::getGender();

        $account = app(TrustpilotPersonGenerator::class)->getPerson(
            self::COUNTRY_CODE,
            $gender
        );

        $freeEmail = $this->freeEmail();
        if (!$freeEmail) {
            return null;
        }

        $trustpilotAccount = new TrustpilotAccount();
        $trustpilotAccount->display_name = $account->displayName;
        $trustpilotAccount->country_code = self::COUNTRY_CODE;
        $trustpilotAccount->browserProfile()->associate($browserProfile);
        $trustpilotAccount->email()->associate($freeEmail);
        $trustpilotAccount->save();

        return $trustpilotAccount;
    }

    public function registered(TrustpilotAccount $trustpilotAccount): void
    {
        $trustpilotAccount->registered_at = now();
        $trustpilotAccount->status = AccountStatus::registered;
        $trustpilotAccount->save();
    }

    protected function freeEmail(): ?Email
    {
        return app(EmailManager::class)
            ->selectFreeForRelation('trustpilotAccount')
            ->whereRaw('email REGEXP ".com$"')
            ->first();
    }
}
