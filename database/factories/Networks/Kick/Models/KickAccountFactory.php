<?php

namespace Database\Factories\Networks\Kick\Models;

use App\Models\BrowserProfile;
use App\Models\Email;
use App\Networks\Kick\Models\KickAccount;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class KickAccountFactory extends Factory
{
    protected $model = KickAccount::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'username' => fake()->lastName,
            'password' => Str::random(8),
            'date_of_birth' => fake()->date(),
            'browser_profile_id' => BrowserProfile::factory(),
            'email_id' => Email::factory(),
        ];
    }
}
