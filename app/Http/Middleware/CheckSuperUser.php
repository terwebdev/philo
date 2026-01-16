<?php

namespace App\Http\Middleware;

use Closure;

class CheckSuperUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
	public function __construct() {
	}
	
    public function handle($request, Closure $next) {
    /*	$oUser = $request->user();
    	if(!$oUser->isSuperUser()) {
    		abort(403, 'Unauthorized action.');
    	}
        return $next($request);*/
    }
}
