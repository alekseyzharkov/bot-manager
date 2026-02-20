<?php

namespace Database\Factories;

use App\Enums\ProxyCategory;
use App\Enums\ProxyProvider;
use App\Enums\ProxyStatus;
use App\Enums\ProxyType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProxyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'type' => ProxyType::http,
            'status' => ProxyStatus::active,
            'category' => ProxyCategory::mobileRussian,
            'provider' => ProxyProvider::mobileProxy,
            'login' => Str::random(6),
            'password' => Str::random(8),
            'host' => fake()->domainName,
            'port' => fake()->numberBetween(8080, 9090),
            'reset_url' => fake()->url,
            'max_threads' => 5,
            'description' => fake()->text(100),
        ];
    }
}
