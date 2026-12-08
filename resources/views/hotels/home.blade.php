@extends('frontend.inc.main')

@section('title')
    <title>{{ config('hotel.name') }} | Cari hotel di seluruh Indonesia</title>
@endsection

@section('body-class', 'has-hero')

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <img src="/img/opt/hero.jpg" alt="" width="1920" height="1440" fetchpriority="high">
        <div class="wrap hero__body">
            <h1 class="h-hero mb-3" id="hero-title">Mau menginap<br><em>di mana?</em></h1>
            @include('hotels.form', ['action' => '/hotels', 'button' => 'Cari hotel'])
        </div>
    </section>

    <section class="section" aria-labelledby="popular-title">
        <div class="wrap">
            @include('hotels.demo-note')
            <h2 class="h-section" id="popular-title">Tujuan populer</h2>
            <p class="lead-muted">Harga untuk 1 malam, dua minggu lagi, 2 dewasa.</p>
            <ul class="city-grid">
                @foreach ($popular as $city)
                    <li class="reveal">
                        <a href="/hotels?{{ http_build_query(['city' => $city] + $stay) }}">
                            <span>{{ $city }}</span>
                            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="section section--forest" aria-labelledby="how-title">
        <div class="wrap">
            <h2 class="h-section" id="how-title">Tiga langkah</h2>
            <ol class="steps">
                <li><strong>Pilih kota</strong> Ketik nama kota atau daerah di Indonesia.</li>
                <li><strong>Bandingkan</strong> Saring menurut bintang, harga, dan nama hotel.</li>
                <li><strong>Lihat kamar</strong> Cek foto, pilihan kamar, dan syarat pembatalan.</li>
            </ol>
        </div>
    </section>
@endsection
