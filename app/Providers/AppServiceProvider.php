<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Admin;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Homeslider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        View::composer(['frontend.*', 'profile.*', 'auth.*', 'admin.*'], function ($view) {
            $session_id = Session::get('session_id');
            $user_cart = Cart::where('session_id', $session_id)->get();
            $total_price = $user_cart->sum('pro_price');
            $data['category'] = Category::where('status', '0')->get(); //for admin
            $data['front_categories'] = Category::where('status', '1')->limit(4)->get(); //for frontend
            $setting = Setting::first();
            $data['admin'] = Auth::guard('admin')->user();

            // Check if the user is authenticated before accessing notifications
            if (Auth::check()) {
                $data['user'] = Auth::user();
                $data['notifications'] = $data['user']->unreadNotifications()->latest()->get();
            } else {
                $data['user'] = null; // Set user to null if not authenticated
                $data['notifications'] = []; // Empty array for notifications
            }

            $view->with('setting', $setting);
            $view->with('user_cart', $user_cart);
            $view->with('total_price', $total_price);
            $view->with('category', $data['category']);
            $view->with('front_categories', $data['front_categories']);
            $view->with('user', $data['user']);
            $view->with('admin', $data['admin']);
            $view->with('notifications', $data['notifications']);
        });
    }
}
