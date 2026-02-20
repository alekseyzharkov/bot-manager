<?php

namespace App\Http\Controllers;

use App\Http\Resources\Api\WorkerResource;
use App\Managers\WorkerManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkersController extends Controller
{
    private WorkerManager $workerManager;

    public function __construct(WorkerManager $workerManager)
    {
        $this->workerManager = $workerManager;
    }

    public function init()
    {
        $worker = $this->workerManager->init();

        return new WorkerResource($worker);
    }

    public function ip(Request $request): JsonResponse
    {
        return response()->json(['data' => ['ip' => $request->ip()]]);
    }
}
