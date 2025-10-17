<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\Category;
use App\Models\Homeslider;
use App\Models\Cart;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        $data['category'] = Category::where('status', '1')->get();
        $data['Home_slider'] = Homeslider::where('status', '1')->get();

        return view('auth.login', $data);
    }

    /**
     * Handle an incoming authentication request.
     */
    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     if (Auth::user()->usertype == 'admin') {
    //         return redirect()->intended(RouteServiceProvider::ADMIN_HOME)->with('message', 'You are Logged in as Administrator');
    //     } elseif (Auth::user()->usertype == 'user') {
    //         return redirect()->intended(RouteServiceProvider::HOME)->with('message', 'You are Logged in Successfully!');
    //     }
    // }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    // public function destroy(Request $request): RedirectResponse
    // {
    //     Session()->forget('coupon_amount');
    //     Session()->forget('coupon_code');

    //     $session_id = session()->get('session_id');
    //     Cart::where('session_id', $session_id)->delete();
    //     Cart::where('user_email', Auth::user()->email)->delete();

    //     Auth::logout();
    //     $request->session()->invalidate();

    //     $request->session()->regenerateToken();

    //     return redirect('/')->with('message', 'You are Logged Out');
    // }


    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::guard('web')->check()) {

            Session()->forget('coupon_amount');
            Session()->forget('coupon_code');

            $session_id = session()->get('session_id');
            Cart::where('session_id', $session_id)->delete();
            Cart::where('user_email', Auth::user()->email)->delete();
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect('/')->with('message', 'You are Logged Out');
    }
}
