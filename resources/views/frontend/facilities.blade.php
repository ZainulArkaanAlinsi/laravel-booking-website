@extends('frontend.inc.main')

@section('title')
    <title>{{ config('hotel.name') }} | Fasilitas</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <p class="eyebrow">Fasilitas</p>
        <h1 class="h-page mb-0">Yang tersedia <em>untuk tamu.</em></h1>
    </div>

    <div class="wrap pb-5">
        @include('frontend.inc.facility-grid')
        <p class="mt-5 mb-0"><a class="btn btn-primary" href="/rooms">Lihat kamar</a></p>
    </div>
@endsection
