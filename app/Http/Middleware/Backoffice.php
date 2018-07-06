<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class Backoffice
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
        if (Auth::user() && Auth::user()->is_super_admin) {
            return $next($request);
        } else {
            dd(__METHOD__.':'.__LINE__, '__ no way !__');
        }
    }
}
