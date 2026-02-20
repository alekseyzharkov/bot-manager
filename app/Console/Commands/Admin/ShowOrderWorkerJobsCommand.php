<?php

namespace App\Console\Commands\Admin;

use App\Http\Resources\Admin\WorkerJobResource;
use App\Managers\OrdersAdminManager;
use Illuminate\Console\Command;

class ShowOrderWorkerJobsCommand extends Command
{
    protected $signature = 'orders-admin:jobs
                            {orderId : order ID}
                            {limit : limit}
                            {withErrors : show errors}';

    protected $description = 'Show order\'s worker jobs by order ID';

    public function handle(): void
    {
        $jobs = app(OrdersAdminManager::class)->uncompletedWorkerJobs(
            $this->argument('orderId'),
            $this->argument('limit'),
            (bool)$this->argument('withErrors')
        );

        dump(json_decode(WorkerJobResource::collection($jobs)->toJson()));
    }
}
