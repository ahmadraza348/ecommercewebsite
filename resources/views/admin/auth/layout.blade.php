<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="../">
    <meta charset="utf-8">
    <meta name="author" content="Softnio">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description"> <!-- Fav Icon  -->
    <link rel="shortcut icon" href="{{ asset('admin_theme/images/favicon.png') }}">
    <!-- Page Title  -->
    <title>
        @yield('title', 'Dashboard')
    </title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{ asset('admin_theme/assets/css/dashlite.css?ver=3.1.2') }}">
    <link id="skin-default" rel="stylesheet" href="{{ asset('admin_theme/assets/css/theme.css?ver=3.1.2') }}">
    @stack('styles')
</head>

<body class="nk-body bg-lighter npc-general has-sidebar ">
    <div class="nk-app-root">
        <div class="nk-main ">
            @include('sweetalert::alert')

            @yield('login')
            @yield('forget_password')
            @yield('reset_password')
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')

</body>

</html>
