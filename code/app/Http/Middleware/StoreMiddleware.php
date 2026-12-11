<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class StoreMiddleware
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
        //return $next($request);
        if(Session::has('StoreLogin')){
            return $next($request);
        }else{
//            return redirect(url()->previous()->withInput()->with('status', 'Profile updated!'));
            return redirect(route('store.panel.login'));
        }
    }
}
