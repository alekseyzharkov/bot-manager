<?php

namespace Tests\Integration;

use App\Enums\OrderStatus;
use App\Enums\WorkerJobStatus;
use App\Managers\Actions\ActionTypeManager;
use App\Models\Order;
use App\Models\WorkerJob;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ActionManagerTest extends TestCase
{
    use DatabaseTransactions;

    public function testCompleteYoutubeAction()
    {
        Event::fake();
        $order = Order::factory()->youtubeChannelPromotable()->create([
            'quantity' => 1,
            'status' => OrderStatus::inProcess,
        ]);
        $workerJob = WorkerJob::factory()->youtube()->create();
        $order->actions()->attach($workerJob->action);

        app(ActionTypeManager::class)->setActionType($workerJob->action_type)->complete($workerJob);

        $this->assertDatabaseHas(WorkerJob::class, [
            'status' => WorkerJobStatus::completed,
        ]);
        $this->assertDatabaseHas(Order::class, [
            'current_quantity' => 1,
            'status' => OrderStatus::completed,
        ]);
    }
}
