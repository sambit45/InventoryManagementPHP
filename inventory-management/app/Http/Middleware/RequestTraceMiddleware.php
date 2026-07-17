<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class RequestTraceMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('RequestTraceMiddleware::handle start', [
            'method' => $request->method(),
            'path' => $request->path(),
            'full_url' => $request->fullUrl(),
            'input' => $request->except(['password', 'password_confirmation']),
        ]);

        $response = $next($request);

        Log::info('RequestTraceMiddleware::handle end', [
            'method' => $request->method(),
            'path' => $request->path(),
            'status' => $response->status(),
        ]);

        return $response;
    }
}
