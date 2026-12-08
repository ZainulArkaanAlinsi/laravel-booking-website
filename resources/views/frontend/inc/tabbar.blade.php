@php
    $account = Auth::check() ? '/myaccount' : '/login';
    $tabs = [
        ['/', 'Beranda', 'house', Request::is('/')],
        filled(config('services.liteapi.key'))
            ? ['/hotels', 'Hotel', 'building', Request::is('hotels*')]
            : ['/rooms', 'Kamar', 'door-open', Request::is('rooms*', 'order*')],
        [Auth::check() ? '/history' : '/login', 'Pesanan', 'bag', Request::is('history*', 'bayar*', 'invoice*')],
        [$account, Auth::check() ? 'Akun' : 'Masuk', 'person', Request::is('myaccount*')],
    ];
@endphp
<nav class="tabbar" aria-label="Navigasi cepat">
    @foreach ($tabs as [$url, $label, $icon, $active])
        <a href="{{ $url }}" @if ($active) aria-current="page" @endif>
            <i class="bi bi-{{ $icon }}{{ $active ? '-fill' : '' }}" aria-hidden="true"></i>
            <span>{{ $label }}</span>
        </a>
    @endforeach
</nav>
