<?php

namespace Database\Factories\Networks\Google\Models;

use App\Enums\CountryCode;
use App\Models\BrowserProfile;
use App\Models\Proxy;
use App\Networks\Google\Models\GoogleAccount;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GoogleAccountFactory extends Factory
{
    protected $model = GoogleAccount::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'login' => Str::random(6),
            'email' => fake()->unique()->safeEmail(),
            'password' => Str::random(8),
            'first_name' => fake()->name,
            'last_name' => fake()->lastName,
            'date_of_birth' => fake()->date(),
            'browser_profile_id' => BrowserProfile::factory(),
            'country_code' => CountryCode::ru,
        ];
    }
}
