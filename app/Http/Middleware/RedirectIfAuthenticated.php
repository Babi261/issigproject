<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            $authGuard = Auth::guard($guard);

            if ($authGuard->check()) {
                $user = $authGuard->user();

                if ($user && $user->hasRole('responsable')) {
                    return redirect()->route('dashboard');
                }

                if ($user && $user->hasRole('user')) {
                    return redirect()->route('dashboardclient');
                }

                return redirect('/');
            }
        }

        return $next($request);
    }
}
