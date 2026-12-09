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
                    @include('hotels.card', ['hotel' => $hotel, 'stayQuery' => Arr::only($search, ['from', 'to', 'adults'])])
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-4">{{ $hotels->links('pagination::bootstrap-5') }}</div>
        @else
            <p class="muted">Pilih kota mana saja di Indonesia dan tanggal untuk melihat hotel serta harga yang tersedia.</p>
        @endif
    </div>

    @if ($nearby->isNotEmpty())
        <section class="wrap block" aria-labelledby="nearby-title">
            <div class="tools">
                <h2 class="subtitle mb-0" id="nearby-title">Penginapan lain di {{ ucwords($search['city']) }}</h2>
                <a class="fw-bold" href="/penginapan?place={{ urlencode($search['city']) }}">Lihat semua {{ number_format($nearbyTotal, 0, ',', '.') }}</a>
            </div>
            <p class="muted small">Dari direktori OpenStreetMap. Tanpa harga, belum bisa dipesan di sini.</p>
            <div class="lodges">
                @foreach ($nearby as $lodging)
                    @include('lodgings.card')
                @endforeach
            </div>
        </section>
    @endif
@endsection
