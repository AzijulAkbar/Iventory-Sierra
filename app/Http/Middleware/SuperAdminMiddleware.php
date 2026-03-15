<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->role === 'superadmin') {
            return $next($request);
        }

        abort(403, 'Unauthorized. Superadmin access required.');
    }
}
