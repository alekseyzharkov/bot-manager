<?php

namespace App\Networks\Google\Managers\Persons;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Managers\BaseAccountManager;
use App\Managers\EmailManager;
use App\Managers\Persons\PersonGenerator;
use App\Managers\WorkerJobsManager;
use App\Models\AbstractAccount;
use App\Models\AndroidAccount;
use App\Models\BrowserProfile;
use App\Models\Email;
use App\Models\PhoneNumber;
use App\Networks\Google\Events\GoogleAccountActivated;
use App\Networks\Google\Events\GoogleAccountBanned;
use App\Networks\Google\Managers\Actions\GoogleAccountEnableOtpManager;
use App\Networks\Google\Managers\Actions\GoogleAccountWarmupManager;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Google\Models\GoogleAccountEnableOtpAction;

class GoogleAccountManager extends BaseAccountManager
{
    private const DEFAULT_WARMUP_COUNT = 7;
    private const COUNTRY_CODE = CountryCode::ru;

    public function create(BrowserProfile $browserProfile): ?GoogleAccount
    {
        $gender = AbstractAccount::getGender();

        $account = app(GooglePersonGenerator::class)->getPerson(
            self::COUNTRY_CODE,
            $gender
        );
        list($firstEnName, $lastEnName) = app(PersonGenerator::class)->namesFromEnLocale($gender);

        $freeEmail = $this->freeEmail();
        if (!$freeEmail) {
            return null;
        }

        $googleAccount = new GoogleAccount();
        $googleAccount->first_name = $firstEnName;
        $googleAccount->last_name = $lastEnName;
        $googleAccount->gender = $gender;
        $googleAccount->country_code = self::COUNTRY_CODE;
        $googleAccount->login = $account->login;
        $googleAccount->email = $account->login . '@gmail.com';
        $googleAccount->date_of_birth = $account->person->dateOfBirth;
        $googleAccount->password = $account->password;
        $googleAccount->browserProfile()->associate($browserProfile);
        $googleAccount->email()->associate($freeEmail);
        $googleAccount->save();

        return $googleAccount;
    }

    public function firstOrCreate(
        string $email,
        string $password,
        Email $additionalEmail,
        BrowserProfile $browserProfile
    ): GoogleAccount {
        /** @var GoogleAccount $googleAccount */
        $googleAccount = GoogleAccount::query()->firstWhere('email', $email);
        if ($googleAccount) {
            return $googleAccount;
        }

        $gender = AbstractAccount::getGender();
        list($firstEnName, $lastEnName) = app(PersonGenerator::class)->namesFromEnLocale($gender);

        $account = app(GooglePersonGenerator::class)->getPerson(
            self::COUNTRY_CODE,
            $gender
        );

        $googleAccount = new GoogleAccount();
        $googleAccount->first_name = $firstEnName;
        $googleAccount->last_name = $lastEnName;
        $googleAccount->email = $email;
        $googleAccount->password = $password;
        $googleAccount->gender = $gender;
        $googleAccount->country_code = self::COUNTRY_CODE;
        $googleAccount->login = strtok($email, '@');
        $googleAccount->date_of_birth = $account->person->dateOfBirth;
        $googleAccount->status = AccountStatus::unauthorized;
        $googleAccount->browserProfile()->associate($browserProfile);
        $googleAccount->email()->associate($additionalEmail);
        $googleAccount->save();

        return $googleAccount;
    }

    public function ban(AbstractAccount $account): void
    {
        parent::ban($account);

        if ($account->androidAccount) {
            $this->associateAndroidAccount($account->androidAccount);
            $account->android_account_id = null;
            $account->save();
        }

        event(new GoogleAccountBanned($account));
    }
    public function registered(GoogleAccount $googleAccount, ?string $phoneNumber = null): void
    {
        $googleAccount->registered_at = now();
        $googleAccount->status = AccountStatus::registered;
        if ($phoneNumber) {
            $this->addPhone($googleAccount, $phoneNumber);
        }

        $googleAccount->save();

        app(GoogleAccountWarmupManager::class)->create($googleAccount, self::DEFAULT_WARMUP_COUNT);
    }

    public function phoneAdded(GoogleAccount $googleAccount, string $phoneNumber): void
    {
        $this->addPhone($googleAccount, $phoneNumber);
        $googleAccount->save();
    }

    public function otpEnabled(GoogleAccount $googleAccount): void
    {
        $googleAccount->status = AccountStatus::active;
        $googleAccount->save();
    }

    public function requireOtp(GoogleAccount $googleAccount): void
    {
        $googleAccount->status = AccountStatus::required2fa;
        $googleAccount->save();

        app(WorkerJobsManager::class)->removeWorkerJobsForAccount($googleAccount);

        app(GoogleAccountEnableOtpManager::class)
            ->createAccountAction($googleAccount, new GoogleAccountEnableOtpAction());
    }

    public function warmUpComplete(GoogleAccount $googleAccount): void
    {
        ++$googleAccount->warmup_count;

        if ($googleAccount->warmup_count >= self::DEFAULT_WARMUP_COUNT) {
            $googleAccount->status = AccountStatus::active;

            event(new GoogleAccountActivated($googleAccount));
        }

        $googleAccount->save();
    }

    public function associateAndroidAccount(AndroidAccount $androidAccount): void
    {
        $googleAccount = GoogleAccount::query()
            ->whereDoesntHave('androidAccount')
            ->where('status', AccountStatus::active)
            ->orderByDesc('warmup_count')
            ->first();
        if (!$googleAccount) {
            return;
        }

        $googleAccount->androidAccount()->associate($androidAccount);
        $googleAccount->save();
    }

    protected function freeEmail(): ?Email
    {
        return app(EmailManager::class)
            ->selectFreeForRelation('googleAccount')
            ->first();
    }

    private function addPhone(GoogleAccount $googleAccount, string $phone): void
    {
        /** @var PhoneNumber $phoneNumber */
        $phoneNumber = PhoneNumber::firstOrCreate(['phone_number' => $phone]);
        if (!$phoneNumber->googleAccounts->contains($googleAccount)) {
            $phoneNumber->googleAccounts()->save($googleAccount);
        }
    }
}
