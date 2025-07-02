<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->hasRole('seller') && Auth::user()->fields->status == 'inactive') {
            Auth::logout();
            return redirect()->route('get.login')->with('error', 'Your account is inactive. Please contact support.');
        }

        return $next($request);
    }
}
