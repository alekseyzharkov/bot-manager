<?php

namespace App\Networks\Rutube\Managers\Persons;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Managers\BaseAccountManager;
use App\Managers\EmailManager;
use App\Managers\NicknameManager;
use App\Models\AbstractAccount;
use App\Models\BrowserProfile;
use App\Models\Email;
use App\Models\Nickname;
use App\Networks\Rutube\Models\RutubeAccount;

class RutubeAccountManager extends BaseAccountManager
{
    private const COUNTRY_CODE = CountryCode::ru;

    public function create(BrowserProfile $browserProfile): ?RutubeAccount
    {
        $gender = AbstractAccount::getGender();

        $account = app(RutubePersonGenerator::class)->getPerson(
            self::COUNTRY_CODE,
            $gender
        );

        $freeEmail = $this->freeEmail();
        if (!$freeEmail) {
            return null;
        }

        $freeNickname = $this->freeNickname();
        if (!$freeNickname) {
            return null;
        }

        $rutubeAccount = new RutubeAccount();
        $rutubeAccount->first_name = $account->person->firstName;
        $rutubeAccount->last_name = $account->person->lastName;
        $rutubeAccount->date_of_birth = $account->person->dateOfBirth;
        $rutubeAccount->password = $account->password;
        $rutubeAccount->browserProfile()->associate($browserProfile);
        $rutubeAccount->email()->associate($freeEmail);
        $rutubeAccount->nickname()->associate($freeNickname);
        $rutubeAccount->save();

        return $rutubeAccount;
    }

    public function registered(RutubeAccount $account): void
    {
        $account->status = AccountStatus::registered;
        $account->save();
    }

    public function refreshAccountData(AbstractAccount $account): bool
    {
        $updatedAccount = $this->getPerson();

        $freeEmail = $this->freeEmail();
        if (!$freeEmail) {
            return false;
        }

        $freeNickname = $this->freeNickname();
        if (!$freeNickname) {
            return false;
        }

        $account->first_name = $updatedAccount->person->firstName;
        $account->last_name = $updatedAccount->person->lastName;
        $account->date_of_birth = $updatedAccount->person->dateOfBirth;
        $account->password = $updatedAccount->password;
        $account->nickname()->associate($freeNickname);
        $account->email()->associate($freeEmail);
        $account->save();

        return true;
    }

    protected function freeEmail(): ?Email
    {
        return app(EmailManager::class)
            ->selectFreeForRelation('rutubeAccount')
            ->inRandomOrder()
            ->whereRaw('email REGEXP "^(.*)@(.*)\.ru$"')
            ->first();
    }

    protected function getPerson(): RutubePerson
    {
        $gender = AbstractAccount::getGender();
        $countryCode = CountryCode::ru;

        return app(RutubePersonGenerator::class)->getPerson(
            $countryCode,
            $gender
        );
    }

    private function freeNickname(): ?Nickname
    {
        return app(NicknameManager::class)
            ->selectFreeForRelation('rutubeAccount')
            ->whereRaw("CHAR_LENGTH(nickname) > 8")
            ->inRandomOrder()
            ->first();
    }
}
