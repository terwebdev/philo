<?php

namespace App\Http\Middleware;

use Closure;

class ChangePassword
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
        $oUser = $request->user();
        // logger('xxxxxx');
        if ($oUser->login_count == 0) {
            // return view('auth.changepassword');
            return response(view('auth.changepassword'));
        }
        return $next($request);
    }
}
