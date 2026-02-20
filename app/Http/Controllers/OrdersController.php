<?php

namespace App\Http\Controllers;

use App\Enums\OrderCancelReason;
use App\Http\Requests\OrderRequest;
use App\Http\Resources\Api\OrderResource;
use App\Managers\OrderManager;
use App\Managers\Structures\NewOrder;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class OrdersController extends Controller
{
    public function store(OrderRequest $request)
    {
        $order = app(OrderManager::class)->create(
            new NewOrder(
                Auth::user(),
                Service::find($request->input('service_id')),
                $request->input('quantity'),
                $request->input('url') ?? '',
                $request->input('options') ?? []
            )
        );

        return new OrderResource($order);
    }

    public function show(Order $order)
    {
        return new OrderResource($order);
    }

    public function cancel(Order $order): void
    {
        app(OrderManager::class)->setOrder($order)->cancel(OrderCancelReason::vastService);
    }
}
