<?php

namespace App\Networks\Vkontakte\Managers\Persons;

use App\Enums\AccountStatus;
use App\Managers\BaseAccountManager;
use App\Managers\BrowserProfileManager;
use App\Networks\Vkontakte\Models\VkontakteAccount;

class VkontakteAccountManager extends BaseAccountManager
{
    public function create(string $phoneNumber, string $password, string $authCode): VkontakteAccount
    {
        /** @var VkontakteAccount $account */
        $account = VkontakteAccount::query()->where('phone_number', $phoneNumber)->first();
        if (!$account) {
            $account = new VkontakteAccount();
            $account->phone_number = $phoneNumber;
            $account->password = $password;
            $account->auth_code = $authCode;
            $account->browserProfile()->associate(
                app(BrowserProfileManager::class)
                    ->getFreeForAccountTypeWithActiveGoogleAccount('vkontakteAccount')
            );
            $account->save();
        }

        return $account;
    }

    public function availableForAuthentication(AccountStatus $status): VkontakteAccount
    {
        /** @var VkontakteAccount $account */
        $account = VkontakteAccount::query()
            ->where('status', $status)
            ->whereDoesntHave('authenticationAction')
            ->first();

        return $account;
    }

    public function setActive(VkontakteAccount $vkontakteAccount): void
    {
        $vkontakteAccount->status = AccountStatus::active;
        $vkontakteAccount->save();
    }
}
