<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // ❌ belum login
        if (!auth()->check()) {

            // API → JSON
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            // WEB → redirect login
            return redirect()->route('login');
        }

        // ❌ role tidak sesuai
        if (!in_array(auth()->user()->role, $roles)) {

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            abort(403);
        }

        return $next($request);
    }
}
