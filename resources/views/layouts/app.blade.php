<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light dark">
    <meta name="theme-color" content="#f5f4f1" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0f0e0c" media="(prefers-color-scheme: dark)">
    <title>@yield('title', 'Cari hotel di Indonesia') · {{ config('hotel.name') }}</title>
    <link rel="icon" href="/brand/mark.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/brand/icon-180.png">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    {{-- Chrome and Edge load the next page while the finger is still on the link. --}}
    <script type="speculationrules">
    {"prefetch": [{"where": {"and": [{"href_matches": "/*"}, {"not": {"href_matches": ["/logout", "/dashboard*", "/picks/*"]}}]}, "eagerness": "moderate"}]}
    </script>
    @yield('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $user = Auth::user();
    $tabs = [
        // [url, label, icon, filled icon when active, active]
        ['/', 'Cari', 'search', 'search', Request::is('/', 'hotels*', 'hotel-checkout')],
        ['/penginapan', 'Direktori', 'map', 'map-fill', Request::is('penginapan*')],
        ['/disimpan', 'Disimpan', 'heart', 'heart-fill', Request::is('disimpan')],
        [$user ? '/history' : '/login', 'Pesanan', 'ticket-perforated', 'ticket-perforated-fill', Request::is('history', 'hotel-bookings*')],
        [$user ? '/myaccount' : '/login', $user ? 'Akun' : 'Masuk', 'person', 'person-fill', Request::is('myaccount*', 'login', 'register')],
    ];
@endphp
<body>
    {{-- Splash: once per visit, removed by app.js. Skipped for reduced motion. --}}
    <div class="splash" id="splash" aria-hidden="true" hidden>
        <svg viewBox="0 0 32 32">
            <rect width="32" height="32" rx="9" fill="#c2410c"/>
            <path fill="#fff" d="M8.5 25.5v-10a7.5 7.5 0 0 1 15 0v10z"/>
            <path fill="#161513" d="M13 25.5V14.8l7.2 2.2v8.5z"/>
        </svg>
        <strong>booking<span>aja</span></strong>
        <small>{{ config('hotel.tagline') }}</small>
    </div>
    <script>
        try {
            if (!sessionStorage.getItem('ba.splash') && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
                document.getElementById('splash').hidden = false;
                sessionStorage.setItem('ba.splash', '1');
            }
        } catch (e) {}
    </script>
    <a class="skip-link" href="#konten">Lompat ke konten</a>

    <header class="top">
        <div class="wrap top__row">
            @include('brand.logo')
            {{-- Filled by app.js with the page title once the large title scrolls away. --}}
            <span class="top__title" aria-hidden="true"></span>
            <nav class="top__nav" aria-label="Menu utama">
                <a href="/hotels" @if (Request::is('hotels*')) aria-current="page" @endif>Cari hotel</a>
                <a href="/penginapan" @if (Request::is('penginapan*')) aria-current="page" @endif>Direktori</a>
                <a href="/disimpan" @if (Request::is('disimpan')) aria-current="page" @endif>Disimpan</a>
                <a href="/about" @if (Request::is('about')) aria-current="page" @endif>Tentang</a>
                @if ($user)
                    <a href="/history" @if (Request::is('history')) aria-current="page" @endif>Pesanan</a>
                    <a href="/myaccount" @if (Request::is('myaccount*')) aria-current="page" @endif>{{ $user->username }}</a>
                @endif
            </nav>
            <div class="d-flex align-items-center gap-2">
                @if ($user?->is_admin)
                    <a class="btn btn-line btn-sm" href="/dashboard" aria-label="Dashboard"><i class="bi bi-speedometer2" aria-hidden="true"></i><span class="d-none d-sm-inline ms-1">Dashboard</span></a>
                @endif
                @if ($user)
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-line btn-sm">Keluar</button>
                    </form>
                @else
                    <a class="btn btn-primary btn-sm" href="/login">Masuk</a>
                @endif
            </div>
        </div>
    </header>

    <main id="konten">
        @foreach (['success' => 'success', 'error' => 'danger', 'loginError' => 'danger'] as $key => $style)
            @if (session($key))
                <div class="wrap pt-3">
                    <div class="alert alert-{{ $style }} mb-0" role="{{ $style === 'danger' ? 'alert' : 'status' }}">{{ session($key) }}</div>
                </div>
            @endif
        @endforeach
        @yield('content')
    </main>

    <footer class="foot">
        <div class="tenun" aria-hidden="true"></div>
        <div class="wrap foot__row">
            <div>
                @include('brand.logo')
                <p class="foot__tag">{{ config('hotel.tagline') }}</p>
                <p class="mb-0">Proyek portofolio buatan Indonesia. Data hotel dari penyedia, pembayaran hanya simulasi.</p>
            </div>
            <nav class="foot__links" aria-label="Tautan bawah">
                <a href="/about">Tentang proyek ini</a>
                <a href="/studi-kasus">Studi kasus</a>
                <a href="/penginapan">Direktori penginapan</a>
                <a href="/?intro=1">Lihat pengenalan</a>
                <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">Data © OpenStreetMap</a>
            </nav>
        </div>
    </footer>

    <div class="loading" id="loading" role="status" hidden>
        <svg viewBox="0 0 32 32" aria-hidden="true">
            <rect width="32" height="32" rx="9" fill="#c2410c"/>
            <path fill="#fff" d="M8.5 25.5v-10a7.5 7.5 0 0 1 15 0v10z"/>
            <path fill="#161513" d="M13 25.5V14.8l7.2 2.2v8.5z"/>
        </svg>
        <span>Mencari kamar terbaik…</span>
    </div>

    <div class="toast-note" id="toast" role="status" aria-live="polite" hidden></div>

    <nav class="tabbar" aria-label="Navigasi cepat">
        @foreach ($tabs as [$url, $label, $icon, $filled, $active])
            <a href="{{ $url }}" @if ($active) aria-current="page" @endif>
                <i class="bi bi-{{ $active ? $filled : $icon }}" aria-hidden="true"></i>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>
</body>
</html>
