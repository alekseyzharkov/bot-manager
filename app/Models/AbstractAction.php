<?php

namespace App\Models;

use App\Enums\ActionType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

abstract class AbstractAction extends Model
{
    public $timestamps = false;

    abstract public function getType(): ActionType;

    public function workerJob(): MorphOne
    {
        return $this->morphOne(WorkerJob::class, 'action');
    }
}
