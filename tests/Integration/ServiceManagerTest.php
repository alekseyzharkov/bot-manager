<?php

namespace Tests\Integration;

use App\Enums\AccountStatus;
use App\Managers\ServiceManager;
use App\Models\Order;
use App\Models\WorkerJob;
use App\Networks\Google\Models\GoogleAccount;
use App\Networks\Youtube\Models\YoutubeAction;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ServiceManagerTest extends TestCase
{
    use DatabaseTransactions;

    public function testGenerateActions()
    {
        GoogleAccount::factory()->count(5)->create(['status' => AccountStatus::active]);
        $order = Order::factory()->youtubeChannelPromotable()->create(['quantity' => 10]);

        app(ServiceManager::class)
            ->setService($order->service)
            ->serviceTypeManager()
            ->setOrder($order)
            ->generateActions();

        $this->assertDatabaseCount(YoutubeAction::class, 5);
        $this->assertDatabaseCount(WorkerJob::class, 5);
    }
}
