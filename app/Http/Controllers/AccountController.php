<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function dashboard()
    {
        $data['category'] = Category::where('status', '1')->get();
        $data['user'] = Auth::user();

        return view('frontend.account.dashboard', $data);
    }

    public function address()
    {
        $data['category'] = Category::where('status', '1')->get();
        $data['user'] = Auth::user();

        return view('frontend.account.address', $data);
    }
    public function account_details()
    {
        $data['category'] = Category::where('status', '1')->get();
        $data['user'] = Auth::user();

        return view('frontend.account.account-details', $data);
    }
}
