<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Pastikan user sudah login dan memiliki peran admin
       if (!$request->user() || !boolval($request->user()->is_admin)) {
    return response()->json(['message' => 'Access denied. Admins only.'], 403);
}


        return $next($request);
    }
}
