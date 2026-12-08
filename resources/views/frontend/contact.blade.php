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
            <div>
                <ul class="settings-list">
                    <li>
                        <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                        <span><small>Alamat</small>{{ config('hotel.address') }}</span>
                    </li>
                    <li>
                        <a href="tel:{{ preg_replace('/[^+0-9]/', '', config('hotel.phone')) }}">
                            <i class="bi bi-telephone-fill" aria-hidden="true"></i>
                            <span><small>Telepon</small>{{ config('hotel.phone') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ config('hotel.email') }}">
                            <i class="bi bi-envelope-fill" aria-hidden="true"></i>
                            <span><small>Email</small>{{ config('hotel.email') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection
