@extends('frontend.front-layouts.layout')

@section('content')
    <!-- Login Area -->
    <div class="bigshop_reg_log_area section_padding_100_50">
        <div class="container">
            <div class="row">
                <div class="col-md-3"></div>
                <div class="col-12 col-md-6">
                    <div class="login_form mb-50">
                        <h5 class="mb-3">Login</h5>

                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group">
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" class="block form-control " type="email" name="email"
                                    :value="old('email')" required autofocus autocomplete="username" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div class="form-group">
                                <x-input-label for="password" :value="__('Password')" />

                                <x-text-input id="password" class="block form-control" type="password" name="password"
                                    required autocomplete="current-password" />

                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>


                            {{-- 
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                    name="remember">
                                <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                            </label> --}}



                            <div class="form-check">
                                <div class="custom-control custom-checkbox mb-3 pl-1">
                                    <input type="checkbox" class="custom-control-input"name="remember" id="remember_me">

                                    <label class="custom-control-label" for="remember_me">Remember me for this
                                        computer</label>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Login</button>
                            Not a member? <a href="{{ route('register') }}"> Register</a>

                        </form>
                        <!-- Forget Password -->

                        @if (Route::has('password.request'))
                            <div class="forget_pass mt-15">
                                <a href="{{ route('password.request') }}">Forget Password?</a>
                            </div>
                        @endif
                    </div>

                    <div class="">
                        <a href="{{ route('auth.google') }}"class="d-block py-1    d-flex justify-content-center ">
                            <img src="https://developers.google.com/identity/images/btn_google_signin_dark_normal_web.png">
                        </a>

                        <a href="{{ route('auth.facebook') }}"class="d-block  py-1   d-flex justify-content-center ">
                            <img src="{{ asset('frontend/img/fb-login.jpeg') }}"style="width:185px" alt="Facebook Login">
                        </a>

                    </div>


                </div>
                <div class="col-md-3"></div>

            </div>
        </div>
    </div>
    <!-- Login Area End -->
@endsection
