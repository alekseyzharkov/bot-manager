<?php

namespace Database\Factories;

use App\Models\WorkerJob;
use App\Networks\Kick\Enums\KickError;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkerJobErrorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'worker_job_id' => WorkerJob::factory(),
            'error_message' => KickError::lockedByCloudflare->value,
            'created_at' => now(),
        ];
    }
}
