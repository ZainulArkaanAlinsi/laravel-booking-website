@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Pesan kamar hotel</title>
@endsection

@section('body-class', 'has-hero')

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        <img src="/img/opt/hero.jpg" alt="Kamar suite dengan tempat tidur besar dan jendela bundar" width="1920"
            height="1440" fetchpriority="high">
        <div class="wrap hero__body">
            <p class="eyebrow text-white">{{ config('hotel.name') }} &middot; {{ config('hotel.area') }}</p>
            <h1 class="h-hero mb-4" id="hero-title">Menginap dengan<br><em>tenang.</em></h1>
            @include('frontend.sectionindex.form')
        </div>
    </section>

    @include('frontend.sectionindex.kamar')
    @include('frontend.sectionindex.facility')
    @include('frontend.sectionindex.swiper')
    @include('frontend.sectionindex.contact')
@endsection
