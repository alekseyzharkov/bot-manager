<?php

namespace App\Networks\Telegram\Managers\Persons;

use App\Enums\AccountStatus;
use App\Enums\WorkerJobStatus;
use App\Events\AccountBanned;
use App\Jobs\SendSlackMessageJob;
use App\Managers\BaseAccountManager;
use App\Managers\WorkerJobsManager;
use App\Models\AbstractAccount;
use App\Models\AndroidAccount;
use App\Models\BrowserProfile;
use App\Networks\Telegram\Enums\TelegramAccountBoostStatus;
use App\Networks\Telegram\Enums\TelegramAccountType;
use App\Networks\Telegram\Enums\TelegramPurpose;
use App\Networks\Telegram\Managers\WorkerJobs\TelegramWorkerJobsManager;
use App\Networks\Telegram\Models\TelegramAccount;
use App\Networks\Telegram\Models\TelegramAccountBoost;
use Carbon\Carbon;

class TelegramAccountManager extends BaseAccountManager
{
    public function create(
        BrowserProfile $browserProfile,
        AndroidAccount $androidAccount,
        string $phoneNumber,
        string $password,
        TelegramPurpose $purpose
    ): TelegramAccount {
        $telegramAccount = TelegramAccount::where('phone_number', $phoneNumber)->first();

        if (!$telegramAccount) {
            $telegramAccount = new TelegramAccount();
            $telegramAccount->phone_number = $phoneNumber;
            $telegramAccount->password = $password;
            $telegramAccount->purpose = $purpose;
            $telegramAccount->browserProfile()->associate($browserProfile);
            $telegramAccount->androidAccount()->associate($androidAccount);
            $telegramAccount->save();
        }

        return $telegramAccount;
    }

    public function authenticated(
        TelegramAccount $telegramAccount,
        ?TelegramAccountType $accountType = null,
        ?Carbon $premiumExpirationDate = null,
        ?bool $androidAuth = false,
        ?int $androidApplicationId = null
    ): void {
        $telegramAccount->authenticated_at = now();
        $telegramAccount->premium_expiration_date = $premiumExpirationDate;
        if ($androidAuth) {
            $telegramAccount->android_application_id = $androidApplicationId;
            $telegramAccount->android_status = AccountStatus::active;
        } else {
            $telegramAccount->status = AccountStatus::active;
        }
        $telegramAccount->type = $accountType;
        $telegramAccount->save();

        $this->updateBoosts($telegramAccount);

        app(TelegramWorkerJobsManager::class)->unpauseWorkerJobsForAccount($telegramAccount);
    }

    public function setType(TelegramAccount $telegramAccount, TelegramAccountType $accountType): void
    {
        $telegramAccount->type = $accountType;
        $telegramAccount->save();

        $this->updateBoosts($telegramAccount);
    }

    public function setPurpose(TelegramAccount $telegramAccount, TelegramPurpose $purpose): void
    {
        $telegramAccount->purpose = $purpose;
        $telegramAccount->save();
    }

    public function updateBoosts(TelegramAccount $account): void
    {
        switch ($account->type) {
            case TelegramAccountType::premium:
                $accountBoosts = $account->boosts();

                $requiredBoostsQuantity = TelegramAccountBoost::BOOSTS_PER_ACCOUNT_QUANTITY - $accountBoosts->count();
                for ($i = 0; $i < $requiredBoostsQuantity; $i++) {
                    $accountBoosts->create();
                }

                $frozenBoosts = $accountBoosts->where('status', TelegramAccountBoostStatus::frozen)->get();
                foreach ($frozenBoosts as $frozenBoost) {
                    app(TelegramAccountBoostManager::class)->refreshStatus($frozenBoost);
                }
                break;

            case TelegramAccountType::standard:
                $this->freezeAccountBoosts($account);
                break;
        }
    }

    public function freezeAccountBoosts(TelegramAccount $account): void
    {
        $account->boosts()->update(['status' => TelegramAccountBoostStatus::frozen]);
        $this->cancelAccountBoostsWorkerJobs($account);
    }

    public function setUnauthorized(AbstractAccount $account): bool
    {
        $statusChanged = parent::setUnauthorized($account);

        if ($statusChanged) {
            SendSlackMessageJob::dispatch(
                "Telegram account with c.ID: "
                . $account->custom_id . " (ph.#: "
                . $account->phone_number . ") needs to be authorised."
            );
        }

        return $statusChanged;
    }

    public function setAndroidUnauthorized(AbstractAccount $account): bool
    {
        if ($account->android_status != AccountStatus::unauthorized) {
            $account->android_status = AccountStatus::unauthorized;
            $account->save();

            return true;
        }
        return false;
    }

    public function ban(AbstractAccount $account): void
    {
        $account->status = AccountStatus::banned;
        $account->android_status = AccountStatus::banned;
        $account->android_account_id = null;
        $account->save();

        event(new AccountBanned($account));
    }

    private function cancelAccountBoostsWorkerJobs(TelegramAccount $account)
    {
        $workerJobIdsToCancel = $account
            ->boosts()
            ->whereIn('status', [
                TelegramAccountBoostStatus::booked,
                TelegramAccountBoostStatus::frozen,
            ])
            ->with('telegramActions.workerJob')
            ->get()
            ->map(function ($item) {
                return $item->telegramActions;
            })
            ->flatten()
            ->pluck('workerJob')
            ->filter(function ($workerJob) {
                return in_array($workerJob->status, WorkerJobStatus::open());
            })
            ->pluck('id');

        if ($workerJobIdsToCancel->isNotEmpty()) {
            app(WorkerJobsManager::class)->cancelMany($workerJobIdsToCancel->all());
        }
    }
}
