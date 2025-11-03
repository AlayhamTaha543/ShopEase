<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreAdminIsAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // if (!auth()->guard('store-admin')->check()) {
        //     dd(auth()->guard());
        //     return response()->json(['message' => 'Unauthenticated.'], 401);
        // }
        return $next($request);
    }
}
