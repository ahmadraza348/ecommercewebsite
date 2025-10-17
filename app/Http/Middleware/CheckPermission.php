<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class CheckPermission
{
    public function handle($request, Closure $next, $permission)
    {
        // Check if the user has the specified permission
        if (Auth::guard('admin')->check() && !Auth::guard('admin')->user()->can($permission)) {
            Alert::error('Unauthorized action', 'You are not allowed to access this');
            return redirect()->back();
        }

        return $next($request);
    }
}
