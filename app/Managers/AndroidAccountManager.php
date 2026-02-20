<?php

namespace App\Managers;

use App\Enums\AccountStatus;
use App\Models\AndroidAccount;
use App\Networks\GooglePlay\Models\AndroidApplication;
use Illuminate\Database\Eloquent\Builder;

class AndroidAccountManager extends BaseAccountManager
{
    public function create(): AndroidAccount
    {
        $account = new AndroidAccount();
        $account->status = AccountStatus::new;
        $account->save();

        return $account;
    }

    public function setInstanceId(AndroidAccount $androidAccount, int $androidInstanceId)
    {
        $androidAccount->android_instance_id = $androidInstanceId;
        $androidAccount->save();
    }

    public function authenticated(AndroidAccount $androidAccount, int $androidInstanceId)
    {
        $androidAccount->android_instance_id = $androidInstanceId;
        $androidAccount->status = AccountStatus::active;
        $androidAccount->save();
    }

    public function withoutApplication(AndroidApplication $application): ?AndroidAccount
    {
        /** @var AndroidAccount $androidAccount */
        $androidAccount = AndroidAccount::query()
            ->where('status', AccountStatus::active)
            ->whereDoesntHave('accountApplications', function (Builder $query) use ($application) {
                $query->where('android_application_id', $application->id);
            })
            ->whereHas('googleAccount', function (Builder $query) {
                $query->where('status', AccountStatus::active);
            })
            ->inRandomOrder()
            ->first();

        return $androidAccount;
    }
}
