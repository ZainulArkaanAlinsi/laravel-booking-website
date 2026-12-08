@php
    $menu = [
        ['url' => '/', 'label' => 'Beranda', 'active' => Request::is('/')],
        ['url' => '/hotels', 'label' => 'Hotel', 'active' => Request::is('hotels*')],
        ['url' => '/rooms', 'label' => 'Kamar', 'active' => Request::is('rooms*')],
        ['url' => '/facilities', 'label' => 'Fasilitas', 'active' => Request::is('facilities*')],
        ['url' => '/about', 'label' => 'Tentang', 'active' => Request::is('about*')],
        ['url' => '/contact', 'label' => 'Kontak', 'active' => Request::is('contact*')],
    ];
@endphp
<header class="site-header">
    <nav class="navbar navbar-expand-lg wrap" aria-label="Menu utama">
        <a class="brand" href="/">Booking-Aj</a>

        <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Buka menu">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
                <p class="brand m-0" id="offcanvasNavbarLabel">Booking-Aj</p>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                    aria-label="Tutup menu"></button>
            </div>
            <div class="offcanvas-body align-items-lg-center">
                <ul class="navbar-nav ms-auto gap-lg-3 align-items-lg-center">
                    @foreach ($menu as $item)
                        <li class="nav-item">
                            <a class="nav-link {{ $item['active'] ? 'active' : '' }}" href="{{ $item['url'] }}"
                                @if ($item['active']) aria-current="page" @endif>{{ $item['label'] }}</a>
                        </li>
                    @endforeach

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="bi bi-person-circle me-1" aria-hidden="true"></i>{{ auth()->user()->username }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-lg-end">
                                @if (auth()->user()->is_admin)
                                    <li><a class="dropdown-item" href="/dashboard">Dashboard</a></li>
                                @endif
                                <li><a class="dropdown-item" href="/myaccount">Akun saya</a></li>
                                <li><a class="dropdown-item" href="/history">Riwayat pesanan</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="/logout" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="/login">Masuk</a></li>
                    @endauth

                    <li class="nav-item">
                        <a class="btn btn-sm btn-line-light" href="{{ filled(config('services.liteapi.key')) ? '/hotels' : '/rooms' }}">{{ filled(config('services.liteapi.key')) ? 'Cari hotel' : 'Pesan kamar' }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
