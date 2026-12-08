@extends('layouts.app')

@section('title', $search ? 'Hotel di ' . $search['city'] : 'Cari hotel')

@section('content')
    <div class="wrap head">
        <h1 class="title mb-3">{{ $search ? 'Hotel di ' . ucwords($search['city']) : 'Cari hotel' }}</h1>
        @include('hotels.form', ['action' => '/hotels', 'button' => 'Cari hotel'])
    </div>

    <div class="wrap block">
        @if (! $configured)
            <div class="card-flat">
                <h2 class="subtitle">Pencarian hotel belum aktif</h2>
                <p class="muted mb-0">Layanan data hotel belum dikonfigurasi.</p>
            </div>
        @elseif ($failed)
            <div class="alert alert-danger" role="alert">Data hotel sedang tidak bisa diambil. Coba lagi sebentar.</div>
        @elseif ($search && ! $available)
            <div class="card-flat">
                <h2 class="subtitle">Tidak ada kamar tersedia</h2>
                <p class="muted mb-0">Coba nama kota atau daerah (misalnya Jakarta, Ubud, Malang), pulau Bali atau Lombok, atau tanggal lain.</p>
            </div>
        @elseif ($search)
            @include('hotels.demo-note')
            @include('hotels.filters')
            <p class="muted small" role="status">{{ $hotels->total() }} hotel di {{ $search['city'] }}, harga total untuk tanggal yang dipilih.</p>
            @if (! $hotels->total())
                <div class="card-flat">
                    <h2 class="subtitle">Tidak ada yang cocok dengan saringan</h2>
                    <p class="muted mb-0">Longgarkan harga, bintang, atau nama hotel.</p>
                </div>
            @endif
            <div class="results">
                @foreach ($hotels as $hotel)
                    <a class="hotel" href="/hotels/{{ $hotel['id'] }}?{{ http_build_query(Arr::only($search, ['from', 'to', 'adults'])) }}">
                        @if (! empty($hotel['main_photo']))
                            <img src="{{ $hotel['main_photo'] }}" alt="" loading="lazy">
                        @else
                            <span class="noimg"></span>
                        @endif
                        <span class="hotel__body">
                            <span class="meta">
                                @if (! empty($hotel['stars']))
                                    <span class="stars" aria-label="Bintang {{ (int) $hotel['stars'] }}">{{ str_repeat('★', min(5, (int) $hotel['stars'])) }}</span>
                                @endif
                                @if (! empty($hotel['rating']))
                                    <span class="score">{{ $hotel['rating'] }}</span>
                                    @if (! empty($hotel['review_count']))
                                        <span>{{ number_format($hotel['review_count'], 0, ',', '.') }} ulasan</span>
                                    @endif
                                @endif
                            </span>
                            <h2>{{ $hotel['name'] }}</h2>
                            <p class="hotel__address">{{ $hotel['address'] ?? '' }}</p>
                            <p class="price">Rp {{ number_format($hotel['offer']['price'], 0, ',', '.') }}</p>
                        </span>
                    </a>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-4">{{ $hotels->links('pagination::bootstrap-5') }}</div>
        @else
            <p class="muted">Pilih kota mana saja di Indonesia dan tanggal untuk melihat hotel serta harga yang tersedia.</p>
        @endif
    </div>
@endsection
