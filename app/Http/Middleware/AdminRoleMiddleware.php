<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class AdminRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
       if (Auth::check() && (Auth::user()->hasRole('ROLE_ADMIN')))
        {
            return $next($request);
        }

        return redirect('/');
    }
}
