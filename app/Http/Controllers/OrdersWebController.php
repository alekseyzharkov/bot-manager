<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderErrorsWebRequest;
use App\Http\Resources\Admin\OrderResource;
use App\Http\Resources\Admin\WorkerJobResource;
use App\Managers\OrdersAdminManager;
use App\Models\Order;

class OrdersWebController extends Controller
{
    public function showWorkerJobsWithErrors(OrderErrorsWebRequest $request)
    {
        $uncompletedWorkerJobs = app(OrdersAdminManager::class)->uncompletedWorkerJobs(
            $request->get('order_id'),
            5,
            $request->get('only_errors')
        );

        $completedWorkerJobs = app(OrdersAdminManager::class)->completedWorkerJobs(
            $request->get('order_id'),
            50
        );

        $orderResult = json_decode(OrderResource::make(Order::find($request->get('order_id')))->toJson());

        $uncompletedJobsResult = json_decode(WorkerJobResource::collection($uncompletedWorkerJobs)->toJson());
        $completedjobsResult = json_decode(WorkerJobResource::collection($completedWorkerJobs)->toJson());

        return view('order-errors', [
            'result' => $uncompletedJobsResult,
            'order' => $orderResult,
            'completed_result' => $completedjobsResult]);
    }
}
