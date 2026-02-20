<?php

namespace Tests\Integration;

use App\Enums\AccountStatus;
use App\Enums\OrderStatus;
use App\Events\AccountBanned;
use App\Managers\Actions\ActionTypeManager;
use App\Models\Order;
use App\Models\WorkerJob;
use App\Models\WorkerJobError;
use App\Networks\Kick\Models\KickAccount;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class WorkerJobErrorManagerTest extends TestCase
{
    use DatabaseTransactions;

    public function testCloudflareKickError()
    {
        Event::fake();
        $order = Order::factory()->kickChannelPromotable()->create([
            'quantity' => 1,
            'status' => OrderStatus::inProcess,
        ]);
        $workerJob = WorkerJob::factory()->kick()->create();
        $order->actions()->attach($workerJob->action);
        $workerJobErrors = WorkerJobError::factory()->count(20)->create([
            'worker_job_id' => $workerJob->id,
        ]);

        app(ActionTypeManager::class)
            ->setActionType($workerJob->action_type)
            ->handleError($workerJobErrors->first());

        $this->assertDatabaseHas(KickAccount::class, [
            'id' => $workerJob->action->account->id,
            'status' => AccountStatus::banned,
        ]);
        Event::assertDispatched(AccountBanned::class);
    }
}
