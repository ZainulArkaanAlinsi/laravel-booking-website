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
    $icon = function (string $name): string {
        foreach (['wifi' => 'wifi', 'parking' => 'p-circle', 'pool' => 'water', 'restaurant' => 'cup-hot', 'breakfast' => 'egg-fried',
            'air con' => 'snow', 'smok' => 'slash-circle', 'front desk' => 'clock', 'safe' => 'shield-lock', 'terrace' => 'tree',
            'garden' => 'tree', 'family' => 'people', 'airport' => 'airplane', 'laundry' => 'basket', 'gym' => 'heart-pulse',
            'fitness' => 'heart-pulse', 'spa' => 'flower1', 'car' => 'car-front', 'tv' => 'tv', 'kitchen' => 'egg'] as $word => $found) {
            if (str_contains(strtolower($name), $word)) {
                return $found;
            }
        }

        return 'check2-circle';
    };
    $cheapest = $offers[0] ?? null;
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
        @php($saved = ['id' => $id, 'name' => $hotel['name'] ?? 'Hotel', 'photo' => $hotel['hotelImages'][0]['url'] ?? ($hotel['main_photo'] ?? null), 'place' => $hotel['city'] ?? ($hotel['address'] ?? null), 'rating' => $hotel['rating'] ?? null, 'url' => '/' . request()->path() . (request()->getQueryString() ? '?' . request()->getQueryString() : '')])
        <div class="head__actions" data-seen="{{ json_encode($saved) }}">
            <button type="button" class="pill-btn fav fav--inline" aria-pressed="false" data-fav="{{ json_encode($saved) }}">
                <i class="bi bi-heart" aria-hidden="true"></i> <span>Simpan</span>
            </button>
            <button type="button" class="pill-btn" data-share="{{ $hotel['name'] ?? 'Hotel' }}">
                <i class="bi bi-box-arrow-up" aria-hidden="true"></i> Bagikan
            </button>
            @if ($lat && $lng)
                <a class="pill-btn" href="https://www.openstreetmap.org/directions?to={{ $lat }}%2C{{ $lng }}" target="_blank" rel="noopener">
                    <i class="bi bi-sign-turn-right" aria-hidden="true"></i> Rute
                </a>
            @endif
        </div>
        <p class="muted mb-0">{{ collect([$hotel['address'] ?? null, $hotel['city'] ?? null, $hotel['zip'] ?? null])->filter()->implode(', ') }}</p>
    </div>

    @if (! empty($hotel['hotelImages']))
        <ul class="photos" aria-label="Foto hotel">
            @foreach (array_slice($hotel['hotelImages'], 0, 10) as $image)
                <li>
                    <button type="button" data-photo="{{ $image['url'] }}" data-bs-toggle="modal" data-bs-target="#viewer" aria-label="Perbesar foto {{ $loop->iteration }}">
                        <img src="{{ $image['url'] }}" alt="{{ $image['caption'] ?? '' }}" loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}">
                    </button>
                </li>
            @endforeach
        </ul>
        <div class="modal fade viewer" id="viewer" tabindex="-1" aria-label="Foto hotel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content">
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    <img id="viewer-photo" alt="">
                </div>
            </div>
        </div>
    @endif

    <div class="wrap block">
        @include('hotels.form', ['action' => '/hotels/' . $id, 'button' => 'Cek harga', 'cities' => null])

        <div class="mt-4" id="kamar">
            @if ($failed)
                <div class="alert alert-danger" role="alert">Data hotel sedang tidak bisa diambil. Coba lagi sebentar.</div>
            @elseif ($search && ! $offers)
                <p class="muted">Tidak ada kamar untuk tanggal ini.</p>
            @elseif ($offers)
                <h2 class="subtitle">Pilihan kamar</h2>
                @include('hotels.demo-note')
                <div class="offers">
                @foreach ($offers as $offer)
                    <article class="card-flat offer">
                        <div>
                            <h3>{{ $offer['name'] }}</h3>
                            <p class="offer__tags mb-0">
                                @if ($offer['board'])
                                    <span><i class="bi bi-cup-hot" aria-hidden="true"></i> {{ $offer['board'] }}</span>
                                @endif
                                <span class="{{ $offer['refundable'] ? 'is-ok' : '' }}"><i class="bi bi-{{ $offer['refundable'] ? 'arrow-counterclockwise' : 'lock' }}" aria-hidden="true"></i> {{ $offer['refundable'] ? 'Bisa dibatalkan sesuai ketentuan' : 'Tidak bisa direfund' }}</span>
                            </p>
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
                </div>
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
            <ul class="amenities">
                @foreach (array_slice($facilities, 0, 18) as $facility)
                    <li><i class="bi bi-{{ $icon($facility) }}" aria-hidden="true"></i>{{ $facility }}</li>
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

    @if ($cheapest)
        <div class="buybar">
            <span><small>Mulai dari</small><strong>Rp {{ number_format($cheapest['price'], 0, ',', '.') }}</strong></span>
            <a class="btn btn-primary" href="#kamar">Pilih kamar</a>
        </div>
    @endif
@endsection
