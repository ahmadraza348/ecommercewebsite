<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title  -->
    <title> @yield('title', 'Raza Ecommerce Store')
    </title>

    <!-- Favicon  -->
    <link rel="icon" href="{{ asset('front-theme/img/core-img/favicon.png') }}">

    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/classy-nav.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/jquery-ui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/icofont.min.css') }}">


    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ asset('front-theme/assets/css/style.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    {{-- toaster --}}

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
    {{-- toaster --}}

    {{-- profile photo upload --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>
    {{-- profile photo upload --}}

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://js.stripe.com/v3/"></script>

</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="spinner-grow" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Header Area -->
    @include('frontend.front-layouts.header')
    <!-- Header Area End -->
    @include('sweetalert::alert')



    @yield('content')


    <!-- Footer Area -->
    @include('frontend.front-layouts.footer')
    <!-- Footer Area -->

    <!-- jQuery (Necessary for All JavaScript Plugins) -->
    <script src="{{ asset('front-theme/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/classy-nav.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/scrollup.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/jarallax.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/jarallax-video.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/wow.min.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/active.js') }}"></script>
    <script src="{{ asset('front-theme/assets/js/custom.js') }}"></script>


    @stack('scripts')

    <script>
        @if (Session::has('message'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.success("{{ session('message') }}");
        @endif

        @if (Session::has('error'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.error("{{ session('error') }}");
        @endif

        @if (Session::has('info'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.info("{{ session('info') }}");
        @endif

        @if (Session::has('warning'))
            toastr.options = {
                "closeButton": true,
                "progressBar": true
            }
            toastr.warning("{{ session('warning') }}");
        @endif
    </script>


</body>

</html>
