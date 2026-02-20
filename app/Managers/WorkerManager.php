<?php

namespace App\Managers;

use App\Models\Worker;
use Illuminate\Support\Str;

class WorkerManager
{
    public function init(): Worker
    {
        $worker = new Worker();

        $worker->api_token = Str::random();
        $worker->save();

        return $worker;
    }
}
