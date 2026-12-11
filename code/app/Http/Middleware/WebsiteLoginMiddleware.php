<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class WebsiteLoginMiddleware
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
        if(Session::has('WebUserLogin')){
            return $next($request);
        }else{
//            return redirect(url()->previous()->withInput()->with('status', 'Profile updated!'));
            return redirect()->back()->withInput()->with('errors','Please Login First');
        }

//        return redirect(route('Login'));
//        return $next($request);

    }
}
