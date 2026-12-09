@extends('layouts.app')

@php
    // [motif, colour] per destination
    $art = [
        'Bali' => ['temple', '#e4572e'], 'Jakarta' => ['tower', '#5b4b8a'], 'Bandung' => ['mountain', '#2f8f6b'],
        'Yogyakarta' => ['temple', '#b7791f'], 'Surabaya' => ['city', '#2f6f9f'], 'Lombok' => ['sea', '#1497a8'],
        'Bogor' => ['mountain', '#4d7c0f'], 'Malang' => ['mountain', '#7c5e99'], 'Semarang' => ['city', '#b4475b'],
        'Medan' => ['city', '#0f766e'], 'Makassar' => ['sea', '#d9692b'], 'Labuan Bajo' => ['sea', '#3159a6'],
    ];
    $soon = fn (array $extra) => '/hotels?' . http_build_query($extra + $stay);
@endphp

@section('content')
    <section class="hero motif">
        <svg class="hero__art" viewBox="0 0 1200 420" preserveAspectRatio="xMaxYMax slice" aria-hidden="true">
            <circle class="scene__sun" cx="1122" cy="100" r="42" fill="#ffcf70"/>
            <path fill="#fff" opacity=".12" d="M0 330 190 170l120 110 150-170 190 200 150-120 190 140 210-120v210H0z"/>
            <path fill="#7c2306" opacity=".55" d="M0 360 160 260l140 80 190-130 170 140 200-90 160 90 180-80v150H0z"/>
            <path fill="#2b0f06" opacity=".7" d="M0 392q150-44 300-8t300-6 300 8 300-18v52H0z"/>
            <g fill="#1d0a04">
                <path d="M1052 404c4-48 3-92-8-124l7-3c16 36 19 82 13 128z"/>
                <path d="M1048 280c-30-18-62-14-84 8 26-6 52-4 76 6-30-2-52 14-62 36 22-18 46-28 70-26zm2 0c22-26 56-30 84-14-30-4-56 4-74 18 30-6 56 8 70 30-24-16-52-24-76-20z"/>
            </g>
        </svg>
        <div class="wrap hero__body">
            <p class="hero__tag"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Dari Sabang sampai Merauke</p>
            <h1 class="hero__title">Mau menginap<br>di mana?</h1>
            <p class="hero__line">{{ config('hotel.tagline') }}</p>
        </div>
    </section>

    <div class="wrap hero__search">
        @if ($configured)
            @include('hotels.form', ['action' => '/hotels', 'button' => 'Cari hotel'])
        @else
            <h2 class="subtitle">Pencarian hotel belum aktif</h2>
            <p class="muted mb-0">Layanan data hotel belum dikonfigurasi.</p>
        @endif
    </div>

    @if ($configured)
        <nav class="wrap shortcuts" aria-label="Pencarian cepat">
            @foreach ([
                ['Hemat', 'tags-fill', '#2f8f6b', $soon(['city' => 'Bandung', 'max_price' => 300000])],
                ['Bintang 4+', 'gem', '#6b3f1d', $soon(['city' => 'Jakarta', 'stars' => 4])],
                ['Rating tinggi', 'star-fill', '#d99a1e', $soon(['city' => 'Yogyakarta', 'sort' => 'rating'])],
                ['Pantai', 'water', '#1497a8', $soon(['city' => 'Bali'])],
            ] as [$label, $icon, $colour, $url])
                <a href="{{ $url }}">
                    <span style="--c: {{ $colour }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
                    {{ $label }}
                </a>
            @endforeach
        </nav>
    @endif

    {{-- Filled by app.js from this browser's history; stays hidden for a first visit. --}}
    <section class="wrap block" id="recent" aria-labelledby="recent-title" hidden>
        <div class="tools">
            <h2 class="subtitle mb-0" id="recent-title">Terakhir kamu lihat</h2>
            <button type="button" class="see-all btn btn-link p-0" data-clear-recent>Hapus</button>
        </div>
        <div class="rail mini-rail" id="recent-list"></div>
    </section>

    @if ($lodgingTotal)
    <section class="wrap stats-band" aria-label="Angka Booking Aja">
        <div><strong>{{ number_format($lodgingTotal, 0, ',', '.') }}</strong><span>penginapan tercatat</span></div>
        <div><strong>{{ number_format($overview['places'], 0, ',', '.') }}</strong><span>kota dan daerah</span></div>
        <div><strong>{{ count(\App\Models\Lodging::KINDS) }}</strong><span>jenis penginapan</span></div>
        <div><strong>{{ count(\App\Models\Lodging::REGIONS) }}</strong><span>gugus pulau besar</span></div>
    </section>
    @endif

    <section class="wrap block" aria-labelledby="popular-title">
        <h2 class="subtitle mb-1" id="popular-title">Tujuan populer</h2>
        <p class="muted small">Harga untuk 1 malam, dua minggu lagi, 2 dewasa.</p>
        <ul class="bento">
            @foreach ($popular as $city => $region)
                @php([$motif, $colour] = $art[$city] ?? ['city', '#2f6f9f'])
                <li class="reveal">
                    <a href="{{ $soon(['city' => $city]) }}" style="--c: {{ $colour }}">
                        <span class="bento__name"><strong>{{ $city }}</strong><small>{{ $region }}</small></span>
                        @isset(config('hotel.nicknames')[$city])
                            <span class="bento__nick">{{ config('hotel.nicknames')[$city] }}</span>
                        @endisset
                        @include('art.scene', ['motif' => $motif])
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    @if ($configured)
        <section class="wrap block" aria-labelledby="picks-title">
            <div class="tools">
                <h2 class="subtitle mb-0" id="picks-title">Rating terbaik minggu depan</h2>
                <div class="segmented" role="group" aria-label="Pilih kota">
                    @foreach (['Bandung', 'Yogyakarta', 'Bali'] as $city)
                        <button type="button" data-picks="/picks/{{ $city }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $city }}</button>
                    @endforeach
                </div>
            </div>
            <div class="rail" id="picks" aria-live="polite">
                @foreach (range(1, 4) as $i)
                    <span class="skeleton"></span>
                @endforeach
            </div>
        </section>
    @endif

    @if ($lodgingTotal)
        <section class="wrap block" aria-labelledby="islands-title">
            <div class="tools">
                <div>
                    <h2 class="subtitle mb-1" id="islands-title">Jelajah Nusantara</h2>
                    <p class="muted small mb-0">{{ number_format($lodgingTotal, 0, ',', '.') }} penginapan se-Indonesia per gugus pulau, dari direktori OpenStreetMap.</p>
                </div>
                <a class="see-all" href="/penginapan">Lihat direktori <i class="bi bi-chevron-right" aria-hidden="true"></i></a>
            </div>
            <ul class="islands">
                @foreach (\App\Models\Lodging::REGIONS as $key => [$name, $colour, $motif])
                    @php($region = $overview['regions'][$key])
                    <li class="island motif reveal" style="--c: {{ $colour }}">
                        @include('art.scene', ['motif' => $motif])
                        <div class="island__body">
                            <h3>{{ $name }}</h3>
                            <p><strong>{{ number_format($region['total'], 0, ',', '.') }}</strong> penginapan</p>
                            <div class="island__places">
                                @foreach ($region['places'] as $place => $count)
                                    <a href="/penginapan?place={{ urlencode($place) }}">{{ $place }} <span>{{ number_format($count, 0, ',', '.') }}</span></a>
                                @endforeach
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="wrap block" aria-labelledby="kinds-title">
            <h2 class="subtitle" id="kinds-title">Mau menginap di mana?</h2>
            @php($kindIcons = ['hotel' => 'buildings', 'resort' => 'sun', 'guest_house' => 'house-heart', 'chalet' => 'tree', 'apartment' => 'building', 'hostel' => 'backpack', 'motel' => 'car-front'])
            <ul class="kinds">
                @foreach (\App\Models\Lodging::KINDS as $kind => $label)
                    <li class="reveal">
                        <a href="/penginapan?kind={{ $kind }}">
                            <i class="bi bi-{{ $kindIcons[$kind] ?? 'house' }}" aria-hidden="true"></i>
                            <strong>{{ $label }}</strong>
                            <span>{{ number_format($overview['kinds'][$kind] ?? 0, 0, ',', '.') }} tempat</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="wrap block" aria-labelledby="top-title">
            <h2 class="subtitle" id="top-title">Daerah dengan penginapan terbanyak</h2>
            <ol class="top-places">
                @foreach ($overview['top'] as $place => $count)
                    <li><a href="/penginapan?place={{ urlencode($place) }}"><b>{{ $loop->iteration }}</b><span>{{ $place }}</span><small>{{ number_format($count, 0, ',', '.') }}</small></a></li>
                @endforeach
            </ol>
        </section>
    @endif

    <section class="wrap block" aria-labelledby="steps-title">
        <h2 class="subtitle" id="steps-title">Pesan dalam tiga langkah</h2>
        <ol class="howto">
            <li class="reveal"><i class="bi bi-search" aria-hidden="true"></i><strong>Cari</strong><span>Ketik kota, pulau, atau julukannya. Pilih tanggal dan jumlah tamu.</span></li>
            <li class="reveal"><i class="bi bi-door-open" aria-hidden="true"></i><strong>Pilih kamar</strong><span>Bandingkan foto, fasilitas, sarapan, dan aturan pembatalan.</span></li>
            <li class="reveal"><i class="bi bi-ticket-perforated" aria-hidden="true"></i><strong>Terima voucher</strong><span>Bayar dengan cara simulasi, voucher langsung muncul dan bisa dicetak.</span></li>
        </ol>
    </section>

    <section class="wrap block" aria-labelledby="how-title">
        <div class="truth motif reveal">
            <h2 class="subtitle" id="how-title">Yang asli, yang simulasi</h2>
            <div class="truth__grid">
                <div><i class="bi bi-building-check" aria-hidden="true"></i><strong>Hotel dan harga</strong><p>Nama, alamat, foto, fasilitas, dan tarif dari penyedia data hotel, saat ini lingkungan uji.</p></div>
                <div><i class="bi bi-calendar2-check" aria-hidden="true"></i><strong>Pemesanan</strong><p>Dikirim ke penyedia dalam mode uji. Tidak ada kamar yang benar-benar dipesan.</p></div>
                <div><i class="bi bi-shield-check" aria-hidden="true"></i><strong>Pembayaran</strong><p>Hanya simulasi. Tidak ada nomor kartu yang diminta dan tidak ada uang yang ditagih.</p></div>
            </div>
        </div>
    </section>
    @include('hotels.intro')
@endsection
