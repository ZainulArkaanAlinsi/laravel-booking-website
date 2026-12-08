@extends('layouts.app')

@section('title', $hotel['name'] ?? 'Hotel')

@php
    // Provider text may contain markup; show it as plain text only.
    $plain = fn (?string $html) => trim(html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html))));
    $times = $hotel['checkinCheckoutTimes'] ?? [];
    $website = $hotel['website'] ?? '';
    $lat = $hotel['location']['latitude'] ?? null;
    $lng = $hotel['location']['longitude'] ?? null;
    $facilities = array_filter($hotel['hotelFacilities'] ?? [], 'is_string');
@endphp

@section('content')
    <div class="wrap head">
        <p class="meta mb-1">
            @if (! empty($hotel['starRating']))
                <span class="stars" aria-label="Bintang {{ (int) $hotel['starRating'] }}">{{ str_repeat('★', min(5, (int) $hotel['starRating'])) }}</span>
            @endif
            @if (! empty($hotel['rating']))
                <span class="score">{{ $hotel['rating'] }}</span>
                @if (! empty($hotel['reviewCount']))
                    <span>{{ number_format($hotel['reviewCount'], 0, ',', '.') }} ulasan</span>
                @endif
            @endif
        </p>
        <h1 class="title mb-2">{{ $hotel['name'] ?? 'Hotel' }}</h1>
        <p class="muted mb-0">{{ collect([$hotel['address'] ?? null, $hotel['city'] ?? null, $hotel['zip'] ?? null])->filter()->implode(', ') }}</p>
    </div>

    @if (! empty($hotel['hotelImages']))
        <ul class="photos" aria-label="Foto hotel">
            @foreach (array_slice($hotel['hotelImages'], 0, 10) as $image)
                <li><img src="{{ $image['url'] }}" alt="{{ $image['caption'] ?? '' }}" loading="lazy"></li>
            @endforeach
        </ul>
    @endif

    <div class="wrap block">
        @include('hotels.form', ['action' => '/hotels/' . $id, 'button' => 'Cek harga', 'cities' => null])

        <div class="mt-4">
            @if ($failed)
                <div class="alert alert-danger" role="alert">Data hotel sedang tidak bisa diambil. Coba lagi sebentar.</div>
            @elseif ($search && ! $offers)
                <p class="muted">Tidak ada kamar untuk tanggal ini.</p>
            @elseif ($offers)
                <h2 class="subtitle">Pilihan kamar</h2>
                @include('hotels.demo-note')
                @foreach ($offers as $offer)
                    <article class="card-flat offer">
                        <div>
                            <h3>{{ $offer['name'] }}</h3>
                            <p class="muted small mb-0">{{ $offer['board'] }}</p>
                            <p class="small mb-0">{{ $offer['refundable'] ? 'Bisa dibatalkan sesuai ketentuan' : 'Tidak bisa direfund' }}</p>
                        </div>
                        <div class="offer__buy">
                            <p class="price mb-0">Rp {{ number_format($offer['price'], 0, ',', '.') }}</p>
                            <p class="small muted mb-1">total menginap</p>
                            @if ($offer['extras'] > 0)
                                <p class="small mb-1">+ Rp {{ number_format($offer['extras'], 0, ',', '.') }} dibayar terpisah</p>
                            @endif
                            @isset($offer['key'])
                                <form action="/hotel-checkout" method="POST" data-loading="Memeriksa…">
                                    @csrf
                                    <input type="hidden" name="offer" value="{{ $offer['key'] }}">
                                    <button type="submit" class="btn btn-primary btn-sm">Pesan</button>
                                </form>
                            @endisset
                        </div>
                    </article>
                @endforeach
            @endif
        </div>

        <h2 class="subtitle mt-5">Informasi hotel</h2>
        <dl class="card-flat facts">
            @foreach ([
                'Check-in mulai' => $times['checkin_start'] ?? null,
                'Check-out' => $times['checkout'] ?? null,
                'Telepon' => $hotel['phone'] ?? null,
                'Email' => $hotel['email'] ?? null,
                'Jenis' => $hotel['hotelType'] ?? null,
            ] as $label => $value)
                <div>
                    <dt>{{ $label }}</dt>
                    <dd>{{ $value ?: 'Tidak tersedia' }}</dd>
                </div>
            @endforeach
            @if (\Illuminate\Support\Str::startsWith($website, ['http://', 'https://']))
                <div>
                    <dt>Situs resmi</dt>
                    <dd><a href="{{ $website }}" rel="noopener nofollow" target="_blank">Buka situs</a></dd>
                </div>
            @endif
        </dl>

        @if ($facilities)
            <h2 class="subtitle mt-4">Fasilitas</h2>
            <ul class="chips">
                @foreach (array_slice($facilities, 0, 24) as $facility)
                    <li>{{ $facility }}</li>
                @endforeach
            </ul>
        @endif

        @if (! empty($hotel['hotelDescription']))
            <h2 class="subtitle mt-4">Tentang hotel</h2>
            <p class="muted">{{ \Illuminate\Support\Str::limit($plain($hotel['hotelDescription']), 900) }}</p>
        @endif

        @if (! empty($hotel['hotelImportantInformation']))
            <h2 class="subtitle mt-4">Perlu diketahui</h2>
            <p class="muted">{{ \Illuminate\Support\Str::limit($plain($hotel['hotelImportantInformation']), 600) }}</p>
        @endif

        @if (is_numeric($lat) && is_numeric($lng))
            <h2 class="subtitle mt-4">Lokasi</h2>
            <iframe class="map" loading="lazy" title="Peta lokasi {{ $hotel['name'] ?? 'hotel' }}"
                src="https://www.openstreetmap.org/export/embed.html?bbox={{ $lng - 0.005 }}%2C{{ $lat - 0.003 }}%2C{{ $lng + 0.005 }}%2C{{ $lat + 0.003 }}&amp;layer=mapnik&amp;marker={{ (float) $lat }}%2C{{ (float) $lng }}"></iframe>
            <p class="small"><a href="https://www.google.com/maps/search/?api=1&amp;query={{ (float) $lat }},{{ (float) $lng }}" target="_blank" rel="noopener">Petunjuk arah di Google Maps</a></p>
        @endif
    </div>
@endsection
