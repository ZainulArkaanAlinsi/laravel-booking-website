@extends('frontend.inc.main')

@section('title')
    <title>{{ config('hotel.name') }} | {{ $hotel['name'] ?? 'Hotel' }}</title>
@endsection

@section('content')
    <div class="wrap page-head">
        @include('hotels.demo-note')
        <h1 class="h-page mb-1">{{ $hotel['name'] ?? 'Hotel' }}</h1>
        <p class="lead-muted mb-0">{{ collect([$hotel['address'] ?? null, $hotel['city'] ?? null])->filter()->implode(', ') }}</p>
    </div>

    @if (! empty($hotel['hotelImages']))
        <ul class="rail" aria-label="Foto hotel">
            @foreach (array_slice($hotel['hotelImages'], 0, 10) as $image)
                <li><span class="poster"><img src="{{ $image['url'] }}" alt="{{ $image['caption'] ?? '' }}" loading="lazy"></span></li>
            @endforeach
        </ul>
    @endif

    <div class="wrap py-4">
        @include('hotels.form', ['action' => '/hotels/' . $id, 'button' => 'Cek harga', 'cities' => null])

        @if (session('error'))
            <div class="alert alert-danger mt-3" role="alert">{{ session('error') }}</div>
        @endif

        <div class="mt-4">
            @if ($failed)
                <div class="alert alert-danger" role="alert">Data hotel sedang tidak bisa diambil. Coba lagi sebentar.</div>
            @elseif ($search && ! $offers)
                <p class="lead-muted">Tidak ada kamar untuk tanggal ini.</p>
            @elseif ($offers)
                <h2 class="h3">Pilihan kamar</h2>
                @foreach ($offers as $offer)
                    <article class="ticket">
                        <div class="ticket__main">
                            <h3 class="h5 mb-1">{{ $offer['name'] }}</h3>
                            <p class="lead-muted small mb-0">{{ $offer['board'] }}</p>
                            <p class="small mb-0">{{ $offer['refundable'] ? 'Bisa dibatalkan sesuai ketentuan' : 'Tidak bisa direfund' }}</p>
                        </div>
                        <div class="ticket__stub">
                            <p class="price mb-0">Rp {{ number_format($offer['price'], 0, ',', '.') }}</p>
                            <p class="small lead-muted mb-0">total menginap</p>
                            @if ($offer['extras'] > 0)
                                <p class="small mb-0">+ Rp {{ number_format($offer['extras'], 0, ',', '.') }} dibayar terpisah</p>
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

        @if (! empty($hotel['hotelDescription']))
            <h2 class="h3 mt-4">Tentang hotel</h2>
            <p class="lead-muted">{{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags(str_replace('<', ' <', $hotel['hotelDescription']))), 900) }}</p>
        @endif
    </div>
@endsection
