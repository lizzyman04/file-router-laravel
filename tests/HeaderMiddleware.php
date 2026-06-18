<?php

namespace FileRouter\Laravel\Tests;

use Closure;
use Illuminate\Http\Request;

/**
 * Test middleware that stamps a header, used to prove that configured
 * middleware is actually applied to file-based routes.
 */
class HeaderMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        $response->headers->set('X-File-Router', 'on');

        return $response;
    }
}
