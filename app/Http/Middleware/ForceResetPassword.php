<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ForceResetPassword
{
    public function handle($request, Closure $next)
    {
        if (
            Auth::check() &&
            Auth::user()->force_reset_password == 1 &&
            !$request->is('password/reset*')
        ) {
            return redirect()->route('password.force.reset');
        }

        return $next($request);
    }

}
