<?php

namespace App\Networks\Trustpilot\Models;

use App\Enums\AccountStatus;
use App\Enums\CountryCode;
use App\Models\AbstractAccount;
use App\Traits\HasEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrustpilotAccount extends AbstractAccount
{
    use HasFactory;
    use HasEmail;

    protected const PROMOTABLE_ACTION_CLASS = TrustpilotAction::class;

    protected $fillable = [
        'display_name',
        'country_code',
        'status',
    ];

    protected $casts = [
        'country_code' => CountryCode::class,
        'status' => AccountStatus::class,
    ];

    protected $attributes = [
        'status' => AccountStatus::new,
    ];

    public function actions(): HasMany
    {
        return $this->hasMany(TrustpilotAction::class);
    }
}
