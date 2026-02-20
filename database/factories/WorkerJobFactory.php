<?php

namespace Database\Factories;

use App\Enums\ActionType;
use App\Enums\ProxyCategory;
use App\Enums\WorkerJobStatus;
use App\Models\Proxy;
use App\Networks\Kick\Models\KickAction;
use App\Networks\Youtube\Models\YoutubeAction;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkerJobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'proxy_category' => ProxyCategory::mobileRussian,
            'action_type' => ActionType::youtube->value,
            'action_id' => fn() => YoutubeAction::factory()->create()->id,
            'priority' => fake()->randomNumber(1),
            'status' => WorkerJobStatus::new->value,
            'planned_at' => now()->subHour(),
        ];
    }

    public function youtube()
    {
        return $this->for(YoutubeAction::factory()->youtubeChannelPromotable(), 'action');
    }

    public function kick()
    {
        return $this->for(KickAction::factory()->kickChannelPromotable(), 'action');
    }
}
