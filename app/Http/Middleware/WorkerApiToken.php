<?php

namespace App\Http\Middleware;

use App\Models\Worker;
use Closure;

class WorkerApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $apiToken =  $request->get('api_token');
        if (!$apiToken) {
            return response('absent token', 403);
        }

        if (!Worker::where('api_token', $apiToken)->first()) {
            return response('invalid token', 401);
        }

        return $next($request);
    }
}
