@extends('frontend.inc.main')

@section('title')
    <title>{{ config('hotel.name') }} | Konfirmasi pesanan</title>
@endsection

@section('content')
    <div class="wrap page-head">
        @include('hotels.demo-note')
        <h1 class="h-page mb-0">Konfirmasi pesanan</h1>
    </div>

    <div class="wrap pb-5">
        <div class="split split--wide align-items-start">
            <form action="/hotel-book" method="POST" data-loading="Memesan…">
                @csrf
                <h2 class="h4">Data tamu</h2>
                <div class="ios-group mb-3">
                    @foreach ([
                        ['first_name', 'Nama depan', 'text', 'given-name', \Illuminate\Support\Str::before($user->Customer->name ?? '', ' ')],
                        ['last_name', 'Nama belakang', 'text', 'family-name', \Illuminate\Support\Str::after($user->Customer->name ?? '', ' ')],
                        ['email', 'Email', 'email', 'email', $user->email],
                        ['phone', 'Telepon', 'tel', 'tel', $user->telp],
                    ] as [$field, $label, $type, $auto, $value])
                        <div class="ios-row">
                            <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                            <input type="{{ $type }}" class="form-control" name="{{ $field }}" id="{{ $field }}"
                                autocomplete="{{ $auto }}" value="{{ $value }}" required>
                        </div>
                    @endforeach
                </div>
                <div class="form-check form-switch switch-row mb-3">
                    <input class="form-check-input" type="checkbox" role="switch" name="agree" id="agree" value="1" required>
                    <label class="form-check-label" for="agree">Saya setuju data ini dikirim ke penyedia hotel.</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Pesan (uji coba)</button>
            </form>

            <aside class="panel">
                <h2 class="h4">{{ $checkout['hotel_name'] }}</h2>
                <p class="mb-2">{{ $checkout['room_name'] }}</p>
                <p class="lead-muted small">
                    {{ \Carbon\Carbon::parse($checkout['check_in'])->locale('id')->isoFormat('D MMM Y') }} –
                    {{ \Carbon\Carbon::parse($checkout['check_out'])->locale('id')->isoFormat('D MMM Y') }},
                    {{ $checkout['adults'] }} dewasa
                </p>
                <p class="price mb-1">Rp {{ number_format($checkout['price'], 0, ',', '.') }}</p>
                @if ($extras > 0)
                    <p class="small">+ Rp {{ number_format($extras, 0, ',', '.') }} dibayar terpisah</p>
                @endif
                <p class="small mb-0">{{ $checkout['refundable'] ? 'Bisa dibatalkan sesuai ketentuan hotel.' : 'Tidak bisa direfund.' }}</p>
                @if ($priceChanged || $termsChanged)
                    <div class="alert alert-warning mt-3 mb-0" role="alert">
                        {{ $priceChanged ? 'Harga berubah sejak pencarian.' : '' }} {{ $termsChanged ? 'Ketentuan berubah.' : '' }} Periksa lagi sebelum memesan.
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
