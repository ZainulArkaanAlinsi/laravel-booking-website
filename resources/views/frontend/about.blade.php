@extends('frontend.inc.main')

@section('title')
    <title>{{ config('hotel.name') }} | Tentang kami</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <p class="eyebrow">Tentang kami</p>
        <h1 class="h-page mb-0">Tempat singgah di <em>{{ config('hotel.area') }}.</em></h1>
    </div>

    <div class="wrap pb-5">
        <div class="split">
            <div class="frame">
                <img class="photo" src="/img/opt/view-1.jpg" alt="Suasana hotel">
            </div>
            <div>
                <p class="lead-muted">Booking-Aj menyediakan pemesanan kamar secara online: pilih tanggal, pilih kamar,
                    bayar uang muka, lalu datang.</p>
                <ul class="meta-list mb-4">
                    @foreach (config('hotel.facilities') as $facility)
                        <li>{{ $facility['name'] }}</li>
                    @endforeach
                </ul>
                <a class="btn btn-primary" href="/rooms">Lihat kamar</a>
            </div>
        </div>
    </div>

    {{-- Live counts from the database. --}}
    <section class="section section--forest" aria-label="Angka hotel">
        <div class="wrap stats">
            @foreach (['Kamar' => $r, 'Tamu terdaftar' => $c, 'Pemesanan' => $t] as $label => $value)
                <div>
                    <p class="h-page mb-1">{{ number_format($value, 0, ',', '.') }}</p>
                    <p class="eyebrow mb-0">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
