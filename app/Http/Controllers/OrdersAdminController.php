<?php

namespace App\Http\Controllers;

use App\Enums\OrderCancelReason;
use App\Enums\OrderStatus;
use App\Managers\OrderManager;
use App\Managers\ServiceManager;
use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;

class OrdersAdminController extends Controller
{
    public function manage(FormRequest $request)
    {
        $action = $request->get('action');
        $orderId = $request->get('order_id');

        $order = Order::find($orderId);
        if ($orderId && !$order) {
            return response('order not found', 404);
        }

        switch ($action) {
            case 'cancel':
                $this->cancelOrder($order, OrderCancelReason::from($request->get('cancel_reason')));
                break;

            case 'unpause':
                $this->unpauseOrder($order);
                break;

            case 'remove_actions':
                $this->removeActions($order);
                break;

            case 'complete':
                $this->complete($order, $request->get('current_quantity'));
                break;

            case 'complete_nonrefillable':
                $this->completeNonRefillable($order);
                break;

            case 'pause':
                $this->pause($order);
                break;
        }

        return view('orders-admin');
    }

    private function cancelOrder(Order $order, OrderCancelReason $reason): void
    {
        app(OrderManager::class)->setOrder($order)->cancel($reason);
    }

    private function unpauseOrder(Order $order): void
    {
        app(OrderManager::class)->setOrder($order)->unPause();
    }

    private function removeActions(Order $order): void
    {
        app(ServiceManager::class)
            ->setService($order->service)
            ->serviceTypeManager()
            ->setOrder($order)
            ->removeActions();
    }

    private function complete(Order $order, ?int $currentQuantity = null): void
    {
        app(OrderManager::class)
            ->setOrder($order)
            ->finishWithQuantity($currentQuantity ?? $order->current_quantity, OrderStatus::completed);
    }
    private function completeNonRefillable(Order $order): void
    {
        app(OrderManager::class)
            ->setOrder($order)
            ->finishWithQuantity($order->current_quantity, OrderStatus::nonrefillable);
    }

    private function pause(Order $order): void
    {
        app(OrderManager::class)
            ->setOrder($order)
            ->pauseWithStatus(OrderStatus::error);
    }
}
