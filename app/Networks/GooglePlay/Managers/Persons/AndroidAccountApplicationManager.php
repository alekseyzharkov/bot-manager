<?php

namespace App\Networks\GooglePlay\Managers\Persons;

use App\Managers\BaseAccountManager;
use App\Models\AndroidAccount;
use App\Networks\GooglePlay\Enums\ApplicationStatus;
use App\Networks\GooglePlay\Models\AndroidAccountApplication;
use App\Networks\GooglePlay\Models\AndroidApplication;

class AndroidAccountApplicationManager extends BaseAccountManager
{
    public function create(
        AndroidAccount $androidAccount,
        AndroidApplication $androidApplication
    ): AndroidAccountApplication {
        /** @var AndroidAccountApplication $androidAccountApplication */
        $androidAccountApplication = AndroidAccountApplication::query()
            ->firstOrCreate([
                'android_account_id' => $androidAccount->id,
                'android_application_id' => $androidApplication->id,
            ]);

        return $androidAccountApplication;
    }

    public function installed(AndroidAccountApplication $androidAccountApplication): void
    {
        $androidAccountApplication->status = ApplicationStatus::installed;
        $androidAccountApplication->installed_at = now();
        $androidAccountApplication->save();
    }

    public function pendingCount(int $applicationId): int
    {
        return AndroidAccountApplication::query()
            ->where('android_application_id', $applicationId)
            ->where('status', ApplicationStatus::pending)
            ->count();
    }
}
