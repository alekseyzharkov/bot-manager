<?php

namespace Tests\Integration;

use App\Enums\OrderStatus;
use App\Enums\PromotableType;
use App\Enums\ServiceType;
use App\Managers\OrderManager;
use App\Managers\Structures\NewOrder;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use App\Networks\Kick\Models\KickChannel;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Bus;
use Tests\TestCase;

class OrdersManagerTest extends TestCase
{
    use DatabaseTransactions;

    public function testCreateKickSubscribers()
    {
        Bus::fake();
        $user = User::factory()->create();
        $kickSubscribersService = Service::factory()->create([
            'type' => ServiceType::kickSubscribers,
        ]);
        $newOrder = new NewOrder(
            $user,
            $kickSubscribersService,
            10,
            'https://kick.com/jchosen',
            []
        );

        app(OrderManager::class)->create($newOrder);

        $this->assertDatabaseHas(Order::class, [
            'service_id' => $kickSubscribersService->id,
            'user_id' => $user->id,
            'status' => OrderStatus::pending,
            'url' => 'https://kick.com/jchosen',
            'price' => 1000000,
            'quantity' => 10,
            'current_quantity' => 0,
            'promotable_type' => PromotableType::kickChannel,
        ]);
        $this->assertDatabaseHas(KickChannel::class, [
            'kick_channel_id' => 'jchosen',
        ]);
    }

    public function orderQuantities(): array
    {
        return [
            [90, 10, 100, 90, OrderStatus::completed, 100],
            [90, 10, 100, 80, OrderStatus::inProcess, 81],
            [90, 10, 1000, 900, OrderStatus::inProcess, 901],
            [90, 10, 1000, 990, OrderStatus::completed, 1000],
            [40, 100, 100, 40, OrderStatus::completed, 100],
        ];
    }

    /**
     * @dataProvider orderQuantities
     * @param $serviceSufficientQuantityPercent
     * @param $serviceMaxMissingQuantity
     * @param $orderQuantity
     * @param $orderCurrentQuantity
     * @param $orderResultStatus
     * @param $orderResultCurrentQuantity
     */
    public function testIncrementQuantityRefillableOrderInProcess(
        $serviceSufficientQuantityPercent,
        $serviceMaxMissingQuantity,
        $orderQuantity,
        $orderCurrentQuantity,
        $orderResultStatus,
        $orderResultCurrentQuantity
    ) {
        $service = Service::factory()->create([
            'type' => ServiceType::kickSubscribers,
            'is_refillable' => true,
            'sufficient_quantity_percent' => $serviceSufficientQuantityPercent,
            'max_missing_quantity' => $serviceMaxMissingQuantity,
        ]);
        $order = Order::factory()->kickChannelPromotable()->create([
            'service_id' => $service->id,
            'quantity' => $orderQuantity,
            'current_quantity' => $orderCurrentQuantity,
            'status' => OrderStatus::inProcess,
        ]);

        app(OrderManager::class)->setOrder($order)->incrementQuantity();

        $this->assertDatabaseHas(Order::class, [
            'id' => $order->id,
            'service_id' => $service->id,
            'status' => $orderResultStatus,
            'quantity' => $orderQuantity,
            'current_quantity' => $orderResultCurrentQuantity,
        ]);
    }
}
