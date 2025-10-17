@extends('frontend.front-layouts.layout')

@section('content')
    <section>
        <div class="container my-5">
            <h2 class="text-center mb-2"><b>Confirm Password</b></h2>
            <div class="row justify-content-center ">
                <div class="col-6 py-5"style=" border-radius:20px">
                    <div class="mb-4 text-sm text-gray-600">
                        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
                    </div>

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <!-- Password -->
                        <div class="form-group">
                            <x-input-label for="password" :value="__('Password')" />

                            <x-text-input id="password" class="block mt-1 w-full form-control" type="password"
                                name="password" required autocomplete="current-password" />

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex justify-end mt-4">
                            <x-primary-button>
                                {{ __('Confirm') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>
@endsection
