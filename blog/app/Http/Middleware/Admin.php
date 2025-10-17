<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
    //  */
    // public function handle(Request $request, Closure $next): Response
    // {

    //     if (Auth()->user() != null && Auth()->user()->usertype == 'admin') {
    //         return $next($request);
    //     } else {
    //         return redirect()->route('login');
    //     }
    // }
    public function handle(Request $request, Closure $next): Response
    {
        // dd(auth('admin')->user()->roles, auth('admin')->user()->permissions);

        if (!auth()->guard('admin')->check()) {
            Alert::error('Stop', 'Please login first');
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
