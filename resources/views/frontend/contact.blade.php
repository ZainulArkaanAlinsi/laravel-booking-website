@extends('frontend.inc.main')

@section('title')
    <title>{{ config('hotel.name') }} | Kontak</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <p class="eyebrow">Kontak</p>
        <h1 class="h-page mb-0">Hubungi <em>kami.</em></h1>
    </div>

    <div class="wrap pb-5">
        <div class="split split--wide align-items-stretch">
            <div class="frame">
                <iframe class="w-100 h-100 border-0" title="Peta lokasi hotel" src="{{ config('hotel.map_embed') }}"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
            <div class="panel">
                <p class="eyebrow">Alamat</p>
                <p>{{ config('hotel.address') }}</p>
                <p class="eyebrow">Telepon</p>
                <p><a href="tel:{{ preg_replace('/[^+0-9]/', '', config('hotel.phone')) }}">{{ config('hotel.phone') }}</a></p>
                <p class="eyebrow">Email</p>
                <p class="mb-0"><a href="mailto:{{ config('hotel.email') }}">{{ config('hotel.email') }}</a></p>
            </div>
        </div>
    </div>
@endsection
