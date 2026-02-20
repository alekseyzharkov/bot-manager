<?php

namespace App\Networks\Twitch\Managers\Persons;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Managers\BaseAccountManager;
use App\Managers\EmailManager;
use App\Managers\NicknameManager;
use App\Models\AbstractAccount;
use App\Models\BrowserProfile;
use App\Models\Email;
use App\Models\Nickname;
use App\Networks\Twitch\Models\TwitchAccount;

class TwitchAccountManager extends BaseAccountManager
{
    public function create(BrowserProfile $browserProfile): ?TwitchAccount
    {
        $account = $this->getPerson();

        $freeEmail = $this->freeEmail();
        if (!$freeEmail) {
            return null;
        }

        $freeNickname = $this->freeNickname();
        if (!$freeNickname) {
            return null;
        }

        $twitchAccount = new TwitchAccount();
        $twitchAccount->date_of_birth = $account->person->dateOfBirth;
        $twitchAccount->password = $account->password;
        $twitchAccount->browserProfile()->associate($browserProfile);
        $twitchAccount->nickname()->associate($freeNickname);
        $twitchAccount->email()->associate($freeEmail);
        $twitchAccount->save();

        return $twitchAccount;
    }

    public function registered(TwitchAccount $twitchAccount): void
    {
        $twitchAccount->registered_at = now();
        $twitchAccount->status = AccountStatus::registered;
        $twitchAccount->save();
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
            ->selectFreeForRelation('twitchAccount')
            ->whereRaw('email REGEXP "^[0-9a-z\_\-]+@.*$"')
            ->first();
    }

    protected function getPerson(): TwitchPerson
    {
        $gender = AbstractAccount::getGender();
        $countryCode = CountryCode::en;

        return app(TwitchPersonGenerator::class)->getPerson(
            $countryCode,
            $gender
        );
    }

    private function freeNickname(): ?Nickname
    {
        return app(NicknameManager::class)
            ->selectFreeForRelation('twitchAccount')
            ->whereRaw("CHAR_LENGTH(nickname) > 8")
            ->inRandomOrder()
            ->first();
    }
}
