<?php

namespace App\Networks\Kick\Managers\Persons;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Enums\WorkerJobStatus;
use App\Managers\BaseAccountManager;
use App\Managers\EmailManager;
use App\Managers\NicknameManager;
use App\Models\AbstractAccount;
use App\Models\BrowserProfile;
use App\Models\Email;
use App\Models\Nickname;
use App\Models\WorkerJob;
use App\Networks\Kick\Models\KickAccount;
use App\Networks\Kick\Models\KickAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class KickAccountManager extends BaseAccountManager
{
    private const CHECK_ACCOUNT_RESULTS_DAYS = 7;

    public function create(BrowserProfile $browserProfile): ?KickAccount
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

        $kickAccount = new KickAccount();
        $kickAccount->username = $account->username;
        $kickAccount->date_of_birth = $account->person->dateOfBirth;
        $kickAccount->password = $account->password;
        $kickAccount->browserProfile()->associate($browserProfile);
        $kickAccount->nickname()->associate($freeNickname);
        $kickAccount->email()->associate($freeEmail);
        $kickAccount->save();

        return $kickAccount;
    }

    public function changeNicknameTo(KickAccount $kickAccount, NickName $nickname): void
    {
        $kickAccount->nickname()->associate($nickname);
        $kickAccount->save();
    }

    public function registered(KickAccount $kickAccount): void
    {
        $kickAccount->registered_at = now();
        $kickAccount->status = AccountStatus::registered;
        $kickAccount->save();
    }

    public function accountCanBeFrozen(KickAccount $kickAccount): bool
    {
        $accountResults = $this->getJobResultsCounters($kickAccount);

        $failedCount = (int)data_get($accountResults, WorkerJobStatus::failed->value);
        $successCount = (int)data_get($accountResults, WorkerJobStatus::completed->value);
        if (!$successCount && !$failedCount) {
            return false;
        }

        if ($failedCount > $successCount) {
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

        $freeNickname = $this->freeNickname();
        if (!$freeNickname) {
            return false;
        }

        $account->username = $newAccount->username;
        $account->date_of_birth = $newAccount->person->dateOfBirth;
        $account->password = $newAccount->password;
        $account->nickname()->associate($freeNickname);
        $account->email()->associate($freeEmail);
        $account->save();

        return true;
    }

    public function freeNickname(): ?Nickname
    {
        return app(NicknameManager::class)
            ->selectFreeForRelation('kickAccount')
            ->whereRaw("CHAR_LENGTH(nickname) > 8")
            ->inRandomOrder()
            ->first();
    }

    protected function freeEmail(): ?Email
    {
        return app(EmailManager::class)
            ->selectFreeForRelation('kickAccount')
            ->whereRaw('email REGEXP "^[0-9a-z\_\-]+@.*$"')
            ->inRandomOrder()
            ->first();
    }

    protected function getPerson(): KickPerson
    {
        $gender = AbstractAccount::getGender();
        $countryCode = CountryCode::ru;

        return app(KickPersonGenerator::class)->getPerson(
            $countryCode,
            $gender
        );
    }

    private function getJobResultsCounters(KickAccount $kickAccount)
    {
        return WorkerJob::query()
            ->select([
                DB::raw('SUM(CASE WHEN status = status THEN 1 ELSE 0 END) as jobs_count'),
                'status',
            ])
            ->whereHasMorph('action', [KickAction::class], function (Builder $query) use ($kickAccount) {
                $query->where('kick_account_id', $kickAccount->id);
            })
            ->where('updated_at', '>', now()->subDays(self::CHECK_ACCOUNT_RESULTS_DAYS))
            ->whereIn('status', [
                WorkerJobStatus::failed,
                WorkerJobStatus::completed,
            ])
            ->groupBy('status')
            ->get()
            ->keyBy('status.value')
            ->map(function ($v) {
                return $v->jobs_count;
            })
            ->all();
    }
}
