<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureResetAccountMatches
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $email = $request->input('email');

        if ($user !== null && is_string($email) && $user->email !== mb_strtolower($email)) {
            $request->validate([
                'confirm_different_account' => ['accepted'],
            ], [
                'confirm_different_account.accepted' => 'Confirm that you want to reset the other account.',
            ]);
        }

        return $next($request);
    }
}
