<?php

namespace App\Jobs;

use App\Exceptions\Handler;
use App\Managers\Proxies\ProxyProviderManager;
use App\Models\Proxy;
use Throwable;

class UnstuckProxyJob extends Job
{
    public $queue = 'proxy';

    public function __construct(private readonly Proxy $proxy)
    {
    }

    public function handle(): void
    {
        try {
            app(ProxyProviderManager::class)->setProxy($this->proxy)->unstuck();
        } catch (Throwable $exception) {
            app(Handler::class)->report($exception);
        }
    }
}
