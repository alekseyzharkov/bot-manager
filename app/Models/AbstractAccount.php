<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\Gender;
use App\Traits\HasBrowserProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

abstract class AbstractAccount extends Model
{
    use HasBrowserProfile;

    public const GENDER_MALE = 'male';
    public const GENDER_FEMALE = 'female';

    protected $attributes = [
        'status' => AccountStatus::class,
    ];

    public function promotableActions(): HasMany
    {
        return $this->hasMany(static::PROMOTABLE_ACTION_CLASS);
    }

    public static function getGender(): Gender
    {
        return collect(Gender::cases())->random();
    }
}
