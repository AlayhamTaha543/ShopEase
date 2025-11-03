<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Check if the user has any of the specified roles
        $hasRole = collect($roles)->contains(function ($role) use ($user) {
            return $user->hasRole($role);
        });

        if (!$hasRole) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}
