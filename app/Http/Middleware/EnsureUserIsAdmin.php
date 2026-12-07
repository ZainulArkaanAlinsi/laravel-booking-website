<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsAdmin
{
    /**
     * Guests go to the login page. Signed-in customers get a 404 so the
     * admin area is not advertised.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return redirect()->guest('/login');
        }

        abort_unless($request->user()->is_admin, 404);

        return $next($request);
    }
}
