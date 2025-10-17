@extends('frontend.front-layouts.layout')

@section('content')
    <!-- Login Area -->
    <div class="bigshop_reg_log_area section_padding_100_50">
        <div class="container">
            <div class="row">



                <div class="col-md-3"></div>
                <div class="col-12 col-md-6">
                    <div class="login_form mb-50">
                        <h5 class="mb-3">Register</h5>


                        <!-- Session Status -->
                        <x-auth-session-status class="mb-4" :status="session('status')" />
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="form-group">
                                <x-input-label for="name" :value="__('Full Name')" />
                                <x-text-input id="name" class="form-control block" type="text" name="name"
                                    :value="old('name')" required autofocus autocomplete="name" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />

                            </div>


                            <div class="form-group">
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" class="form-control block" type="email" name="email"
                                    :value="old('email')" required autocomplete="username" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />


                            </div>


                            <div class="form-group">
                                <x-input-label for="password" :value="__('Password')" />

                                <x-text-input id="password" class="form-control block " type="password" name="password"
                                    required autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />


                            </div>
                            <div class="form-group">
                                <x-input-label for="password_confirmation" :value="__('Repeat Password')" />

                                <x-text-input id="password_confirmation" class="form-control block " type="password"
                                    name="password_confirmation" required autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />

                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">Register</button>
                            Already Registered? <a href="{{ route('login') }}"> Login</a>
                        </form>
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
