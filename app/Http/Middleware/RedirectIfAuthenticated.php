<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        
        foreach ($guards as $guard) {
            $user = Auth::guard($guard)->user();

            if ($user !== null) {
                return redirect()->route(
                    $user->isAdmin() ? 'admin.dashboard' : 'home'
                );
            }
        }

        return $next($request);
    }
}
