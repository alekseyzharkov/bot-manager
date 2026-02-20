<?php

namespace Database\Factories\Networks\Google\Models;

use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Google\Models\GoogleAccountRegistrationAction;
use Illuminate\Database\Eloquent\Factories\Factory;

class GoogleAccountRegistrationActionFactory extends Factory
{
    protected $model = GoogleAccountRegistrationAction::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'google_account_id' => GoogleAccount::factory(),
        ];
    }
}
