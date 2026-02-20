<?php

namespace App\Managers;

use App\Enums\AccountStatus;
use App\Enums\BrowserProfileStatus;
use App\Enums\InterestType;
use App\Models\BrowserProfile;
use App\Reporters\BrowserProfilesReporter;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BrowserProfileManager
{
    public const PATH = 'prod\profiles\%s\%s';

    public function create(): BrowserProfile
    {
        $browserProfile = new BrowserProfile();

        $browserProfile->path = sprintf(
            self::PATH,
            Carbon::now()->toDateString(),
            Str::random()
        );
        $browserProfile->interest_type = $this->randomInterest();
        $browserProfile->save();

        return $browserProfile;
    }

    public function getFreeForAccountType(string $relation): BrowserProfile
    {
        $browserProfile = app(BrowserProfilesReporter::class)
            ->withoutRelation($relation)
            ->statuses([
                BrowserProfileStatus::active,
            ])
            ->builder()
            ->inRandomOrder()
            ->first();

        if (!$browserProfile) {
            $browserProfile = $this->create();
        }

        return $browserProfile;
    }

    public function getFreeForAccountTypeWithActiveGoogleAccount(
        string $relation,
        bool $strict = false
    ): ?BrowserProfile {
        $browserProfile = app(BrowserProfilesReporter::class)
            ->withoutRelation($relation)
            ->withGoogleAccountStatuses([AccountStatus::active])
            ->statuses([
                BrowserProfileStatus::active,
            ])
            ->builder()
            ->inRandomOrder()
            ->first();

        if (!$browserProfile && $strict === false) {
            $browserProfile = $this->getFreeForAccountType($relation);
        }

        return $browserProfile;
    }

    public function getFreeForAccountTypeWithActiveAndroidAccount(
        string $relation,
        bool $strict = false
    ): ?BrowserProfile {
        $browserProfile = app(BrowserProfilesReporter::class)
            ->withoutRelation($relation)
            ->withAndroidAccountStatuses([AccountStatus::active])
            ->statuses([
                BrowserProfileStatus::active,
            ])
            ->builder()
            ->inRandomOrder()
            ->first();

        if (!$browserProfile && $strict === false) {
            $browserProfile = $this->getFreeForAccountType($relation);
        }

        return $browserProfile;
    }

    public function getFreeForAccountTypeWithActiveVkontakteAccount(
        string $relation,
        bool $strict = false
    ): ?BrowserProfile {
        $browserProfile = app(BrowserProfilesReporter::class)
            ->withoutRelation($relation)
            ->withVkontakteAccountStatuses([AccountStatus::active])
            ->statuses([
                BrowserProfileStatus::active,
            ])
            ->builder()
            ->inRandomOrder()
            ->first();

        if (!$browserProfile && $strict === false) {
            $browserProfile = $this->getFreeForAccountType($relation);
        }

        return $browserProfile;
    }

    public function setStatus(BrowserProfile $profile, BrowserProfileStatus $status): void
    {
        $profile->status = $status;
        $profile->save();
    }

    private function randomInterest(): InterestType
    {
        $interests = InterestType::all();

        return InterestType::from($interests[array_rand($interests)]);
    }
}
