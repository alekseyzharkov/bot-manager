<?php

namespace App\Networks\Twitter\Managers\Persons;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Managers\BaseAccountManager;
use App\Managers\EmailManager;
use App\Managers\Persons\PersonGenerator;
use App\Models\AbstractAccount;
use App\Models\BrowserProfile;
use App\Models\Email;
use App\Networks\Twitter\Jobs\TwitterAccountCompleteCoolingJob;
use App\Networks\Twitter\Managers\Actions\TwitterAccountWarmupActionManager;
use App\Networks\Twitter\Models\TwitterAccount;

class TwitterAccountManager extends BaseAccountManager
{
    public const DEFAULT_WARMUP_COUNT = 3;
    private const COOLING_INTERVAL_HOURS = 24;
    private const FAST_ACTON_WARMUPS_QUANTITY = 20;
    private const COUNTRY_CODE = CountryCode::ru;

    public function create(BrowserProfile $browserProfile): ?TwitterAccount
    {
        $gender = AbstractAccount::getGender();

        $account = app(TwitterPersonGenerator::class)->getPerson(
            self::COUNTRY_CODE,
            $gender
        );
        list($firstEnName, $lastEnName) = app(PersonGenerator::class)->namesFromEnLocale($gender);

        $freeEmail = $this->freeEmail();
        if (!$freeEmail) {
            return null;
        }

        $twitterAccount = new TwitterAccount();
        $twitterAccount->twitter_nickname = $account->login;
        $twitterAccount->password = $account->password;
        $twitterAccount->first_name = $firstEnName;
        $twitterAccount->last_name = $lastEnName;
        $twitterAccount->gender = $gender;
        $twitterAccount->country_code = self::COUNTRY_CODE;
        $twitterAccount->date_of_birth = $account->person->dateOfBirth;
        $twitterAccount->browserProfile()->associate($browserProfile);
        $twitterAccount->email()->associate($freeEmail);
        $twitterAccount->save();

        return $twitterAccount;
    }

    public function registered(TwitterAccount $twitterAccount, ?string $twitterNickname = null): void
    {
        $twitterAccount->registered_at = now();
        $twitterAccount->twitter_nickname = $twitterNickname;
        $twitterAccount->status = AccountStatus::registered;
        $twitterAccount->save();

        app(TwitterAccountWarmupActionManager::class)->create($twitterAccount, self::DEFAULT_WARMUP_COUNT);
    }

    public function warmUpComplete(TwitterAccount $twitterAccount): void
    {
        ++$twitterAccount->warmup_count;

        if ($twitterAccount->warmup_count >= self::DEFAULT_WARMUP_COUNT) {
            $twitterAccount->status = AccountStatus::active;
        }

        $twitterAccount->save();
    }

    public function coolDown(TwitterAccount $twitterAccount): void
    {
        $twitterAccount->status = AccountStatus::cooling;
        $twitterAccount->save();

        TwitterAccountCompleteCoolingJob::dispatch($twitterAccount)->delay(
            now()->addHours(self::COOLING_INTERVAL_HOURS)
        );
    }

    public function coolingComplete(TwitterAccount $twitterAccount): void
    {
        if ($twitterAccount->status === AccountStatus::cooling) {
            $twitterAccount->status = AccountStatus::active;
            $twitterAccount->save();
        }
    }

    public function fastAction(TwitterAccount $twitterAccount): bool
    {
         return $twitterAccount->warmup_count > self::FAST_ACTON_WARMUPS_QUANTITY;
    }

    public function firstOrCreate(
        Email $email,
        BrowserProfile $browserProfile,
        string $login,
        ?string $password = null,
        ?string $tfaUrl = null
    ): TwitterAccount {
        /** @var TwitterAccount $twitterAccount */
        $twitterAccount = TwitterAccount::query()->firstWhere('twitter_nickname', $login);
        if ($twitterAccount) {
            return $twitterAccount;
        }

        $twitterAccount = new TwitterAccount();
        $twitterAccount->twitter_nickname = $login;
        $twitterAccount->password = $password;
        $twitterAccount->status = AccountStatus::unauthorized;
        if ($tfaUrl) {
            $twitterAccount->options = [
                '2fa_url' => $tfaUrl,
            ];
        }
        $twitterAccount->email()->associate($email);
        $twitterAccount->browserProfile()->associate($browserProfile);
        $twitterAccount->save();

        return $twitterAccount;
    }

    protected function freeEmail(): ?Email
    {
        return app(EmailManager::class)
            ->selectFreeForRelation('twitterAccount')
            ->whereRaw('email REGEXP ".com$"')
            ->whereNotNull('password')
            ->inRandomOrder()
            ->first();
    }
}
