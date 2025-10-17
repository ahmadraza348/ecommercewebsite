@extends('frontend.front-layouts.layout')

@section('content')
    <section>
        <div class="container my-5">
            <h2 class="text-center mb-2"><b>Forgot Password</b></h2>
            <div class="row justify-content-center ">
                <div class="col-6 py-5"style=" ; border-radius:20px">
                    <!-- Session Status -->
                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="form-group">
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full form-control" type="email"
                                name="email" :value="old('email')" required autofocus />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button>
                                {{ __('Email Password Reset Link') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>
@endsection
