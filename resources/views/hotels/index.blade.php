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
        @if (! $configured)
            <div class="panel">
                <h2 class="h-card">Pencarian hotel belum aktif</h2>
                <p class="lead-muted mb-0">Layanan data hotel belum dikonfigurasi.</p>
            </div>
        @elseif ($failed)
            <div class="alert alert-danger" role="alert">Data hotel sedang tidak bisa diambil. Coba lagi sebentar.</div>
        @elseif ($search && ! $hotels->total())
            <div class="panel">
                <h2 class="h-card">Tidak ada kamar tersedia</h2>
                <p class="lead-muted mb-0">Coba kota atau tanggal lain.</p>
            </div>
        @elseif ($search)
            <p class="lead-muted" role="status">{{ $hotels->total() }} hotel di {{ $search['city'] }}, harga total untuk tanggal yang dipilih.</p>
            <div class="result-list">
                @foreach ($hotels as $hotel)
                    <article class="room-tile">
                        <div class="frame">
                            @if (! empty($hotel['main_photo']))
                                <img class="photo" src="{{ $hotel['main_photo'] }}" alt="" loading="lazy">
                            @endif
                        </div>
                        <div class="room-tile__body">
                            @if (! empty($hotel['rating']))
                                <p class="eyebrow mb-0"><i class="bi bi-star-fill" aria-hidden="true"></i> {{ $hotel['rating'] }}</p>
                            @endif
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
