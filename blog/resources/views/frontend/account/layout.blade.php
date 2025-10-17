@extends('frontend.front-layouts.layout')
@section('content')
    <section class="my-account-area section_padding_100_50">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-3">
                    <div class="my-account-navigation mb-50">
                        <ul>

                            <li class="{{ Route::current()->getName() == 'profile.edit' ? 'active' : '' }}"><a
                                    href="{{ route('profile.edit') }}">Manage Profile</a></li>
                            <li>


                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <a href="{{ route('logout') }}"
                                        onclick="event.preventDefault();
                                        if (confirm('Are you sure you want to logout?')) {
                                            this.closest('form').submit();
                                        }">
                                        Logout
                                    </a>
                                </form>

                            </li>


                        </ul>
                    </div>
                </div>
                <div class="col-12 col-lg-9">
                    @yield('box')
                </div>
            </div>
        </div>
    </section>
@endsection
