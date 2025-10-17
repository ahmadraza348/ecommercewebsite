<?php

namespace App\Http\Controllers\Admin;

use App\Models\Admin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;


class AdminAuthController extends Controller
{
    public function login_form()
    {
        return check_admin_auth('admin.auth.login');
    }

    public function login_form_submit(request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password'); // Create a single array of credentials
        if (Auth::guard('admin')->attempt($credentials)) {
            Alert::success('Well Done', 'You are logged in successfully');
            return redirect()->route('dashboard');
        } else {
            Alert::error('Oops!', 'Invalid Email or Password, Please try again');
            return redirect()->back();
        }
    }
    public function show_forget_Pass_form()
    {
        return check_admin_auth('admin.auth.forget_password');
    }
    public function submit_forget_Pass_form(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $emailExists = DB::table('admins')
            ->where('email', $request->email)
            ->exists();

        if (!$emailExists) {
            Alert::error('Email Not Found', 'The provided email was not found.');
            return redirect()->back();
        }
        $existingToken = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if ($existingToken) {
            Alert::info('Check your inbox', 'Email already has been sent successfully!');
            return redirect()->back();
        }

        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);

        Mail::send('emails.forget_password', ['token' => $token], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Password');
        });

        Alert::success('Check your inbox', 'We have E-mailed yours password reset link!');
        return redirect()->back();
    }

    public function show_reset_pass_form($token)
    {
        $updatePassword = DB::table('password_reset_tokens')
            ->where('token', $token)
            ->first();

        if (!$updatePassword) {
            Alert::error('Invalid Attempt', 'Token has expired or is invalid');
            return redirect()->route('admin.login');
        }
        return view('reset_password_form', ['token' => $token]);
    }

    public function submit_reset_pass_form(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);

        $updatePassword = DB::table('password_reset_tokens')
            ->where([
                'email' => $request->email,
                'token' => $request->token
            ])->first();

        if (!$updatePassword) {
            Alert::error('Invalid Attempt', 'Token has expired or is invalid');
            return redirect()->route('admin.login');
        }

        $newPassword = $request->password;
        Admin::where('email', $request->email)->update(['password' => Hash::make($newPassword)]);
        DB::table('password_reset_tokens')->where(['email' => $request->email])->delete();

        Alert::success('Password Changed', 'Your password has been successfully updated.');
        return redirect()->route('admin.login');
    }


    public function admin_logout()
    {
        auth()->guard('admin')->logout();
        Alert::success('You have done', 'Logout Successfully');
        return redirect()->route('admin.login');
    }
}
