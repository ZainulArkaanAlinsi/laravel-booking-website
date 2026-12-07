<!DOCTYPE html>
<html lang="id">

<head>
    @yield('title')
    @include('frontend.inc.links')
    @yield('link')
    @yield('css')
</head>

<body class="@yield('body-class')">

    <a class="skip-link" href="#konten">Lompat ke konten</a>

    @include('frontend.inc.header')
    @include('frontend.inc.logout')

    <main id="konten">
        @yield('content')
    </main>

    @include('frontend.inc.footer')
    @include('frontend.inc.tabbar')

    @include('vendor.sweetalert.alert')
    @yield('script')

</body>

</html>
