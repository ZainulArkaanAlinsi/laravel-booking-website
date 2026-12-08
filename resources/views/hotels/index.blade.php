@extends('frontend.inc.main')

@section('title')
    <title>{{ config('hotel.name') }} | Hotel di Indonesia</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <h1 class="h-page">Hotel di Indonesia</h1>
        @include('hotels.demo-note')
        @include('hotels.form', ['action' => '/hotels', 'button' => 'Cari hotel'])
    </div>

    <div class="wrap pb-5">
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if (! $configured)
            <div class="panel">
                <h2 class="h-card">Pencarian hotel belum aktif</h2>
                <p class="lead-muted mb-0">Layanan data hotel belum dikonfigurasi.</p>
            </div>
        @elseif ($failed)
            <div class="alert alert-danger" role="alert">Data hotel sedang tidak bisa diambil. Coba lagi sebentar.</div>
        @elseif ($search && ! $available)
            <div class="panel">
                <h2 class="h-card">Tidak ada kamar tersedia</h2>
                <p class="lead-muted mb-0">Coba nama kota atau daerah (misalnya Jakarta, Ubud, Malang), pulau Bali atau Lombok, atau tanggal lain.</p>
            </div>
        @elseif ($search)
            @include('hotels.filters')
            <p class="lead-muted" role="status">{{ $hotels->total() }} hotel di {{ $search['city'] }}, harga total untuk tanggal yang dipilih.</p>
            @if (! $hotels->total())
                <div class="panel">
                    <h2 class="h-card">Tidak ada yang cocok dengan saringan</h2>
                    <p class="lead-muted mb-0">Longgarkan harga, bintang, atau nama hotel.</p>
                </div>
            @endif
            <div class="result-list">
                @foreach ($hotels as $hotel)
                    <article class="room-tile">
                        <div class="frame">
                            @if (! empty($hotel['main_photo']))
                                <img class="photo" src="{{ $hotel['main_photo'] }}" alt="" loading="lazy">
                            @endif
                        </div>
                        <div class="room-tile__body">
                            <p class="hotel-meta">
                                @if (! empty($hotel['stars']))
                                    <span class="hotel-meta__stars" aria-label="Bintang {{ (int) $hotel['stars'] }}">{{ str_repeat('★', min(5, (int) $hotel['stars'])) }}</span>
                                @endif
                                @if (! empty($hotel['rating']))
                                    <span class="hotel-meta__score">{{ $hotel['rating'] }}</span>
                                    @if (! empty($hotel['review_count']))
                                        <span>{{ number_format($hotel['review_count'], 0, ',', '.') }} ulasan</span>
                                    @endif
                                @endif
                            </p>
                            <h2 class="h-card mb-0">{{ $hotel['name'] }}</h2>
                            <p class="lead-muted small mb-0">{{ $hotel['address'] ?? '' }}</p>
                            <p class="price">Rp {{ number_format($hotel['offer']['price'], 0, ',', '.') }}</p>
                            <a class="btn btn-primary" href="/hotels/{{ $hotel['id'] }}?{{ http_build_query(Arr::only($search, ['from', 'to', 'adults'])) }}">Lihat kamar</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-4">{{ $hotels->links('pagination::bootstrap-5') }}</div>
        @else
            <p class="lead-muted">Pilih kota mana saja di Indonesia dan tanggal untuk melihat hotel serta harga yang tersedia.</p>
        @endif
    </div>
@endsection
