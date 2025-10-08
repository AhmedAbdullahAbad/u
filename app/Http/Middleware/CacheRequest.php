<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

final class CacheRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'response|'.md5($request->fullUrl());

        if (Cache::has($key)) {
            $cached = Cache::get($key);

            return response($cached, 200)
                ->header('Content-Type', 'application/json');
        }

        $response = $next($request);

        if ($response->isSuccessful() && $response->headers->get('content-type') === 'application/json') {
            Cache::rememberForever($key, fn () => $response->getContent());
        }

        return $response;
    }
}
