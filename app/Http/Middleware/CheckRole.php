<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, int $role): Response
    {
        $user = $request->user();

        if (! $user || $user->roles === null || $user->roles->value < $role) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
