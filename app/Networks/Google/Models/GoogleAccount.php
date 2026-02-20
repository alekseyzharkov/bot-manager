<?php

namespace App\Networks\Google\Models;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Enums\Gender;
use App\Models\AbstractAccount;
use App\Networks\GooglePlay\Models\GooglePlayAction;
use App\Networks\Youtube\Models\YoutubeAction;
use App\Networks\Youtube\Models\YoutubeOrganicWarmupAction;
use App\Traits\HasAndroidAccount;
use App\Traits\HasEmail;
use App\Traits\HasPhones;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GoogleAccount extends AbstractAccount
{
    use HasFactory;
    use HasPhones;
    use HasEmail;
    use HasAndroidAccount;

    protected const PROMOTABLE_ACTION_CLASS = YoutubeAction::class;

    protected $fillable = [
        'android_account_id',
        'first_name',
        'last_name',
        'gender',
        'login',
        'email',
        'password',
        'date_of_birth',
        'country_code',
        'status',
        'warmup_count',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'gender' => Gender::class,
        'country_code' => CountryCode::class,
        'date_of_birth' => 'date',
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
        'warmup_count' => 0,
    ];

    public function youtubeOrganicWarmUpActions(): HasMany
    {
        return $this->hasMany(YoutubeOrganicWarmupAction::class);
    }

    public function warmUpActions(): HasMany
    {
        return $this->hasMany(GoogleAccountWarmupAction::class);
    }

    public function googlePlayActions(): HasMany
    {
        return $this->hasMany(GooglePlayAction::class);
    }
}
