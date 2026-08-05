<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * @param  string  ...$levels  Allowed levels, e.g. admin,manager
     */
    public function handle(Request $request, Closure $next, string ...$levels): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($levels !== [] && ! $user->hasLevel($levels)) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
