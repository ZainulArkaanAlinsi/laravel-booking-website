@extends('layouts.app')

@section('title', 'Konfirmasi pesanan')

@section('content')
    <div class="wrap head">
        <h1 class="title mb-3">Konfirmasi pesanan</h1>
        @include('hotels.demo-note')
    </div>

    <div class="wrap block two">
        <form action="/hotel-book" method="POST" data-loading="Memproses…">
            @csrf
            <h2 class="subtitle">Data tamu</h2>
            <div class="group mb-4">
                @foreach ([
                    ['first_name', 'Nama depan', 'text', 'given-name', \Illuminate\Support\Str::before($user->Customer->name ?? '', ' ')],
                    ['last_name', 'Nama belakang', 'text', 'family-name', \Illuminate\Support\Str::after($user->Customer->name ?? '', ' ')],
                    ['email', 'Email', 'email', 'email', $user->email],
                    ['phone', 'Telepon', 'tel', 'tel', $user->telp],
                ] as [$field, $label, $type, $auto, $value])
                    <div class="row-field">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input type="{{ $type }}" class="form-control" name="{{ $field }}" id="{{ $field }}"
                            autocomplete="{{ $auto }}" value="{{ $value }}" required>
                    </div>
                @endforeach
            </div>

            <fieldset class="mb-4">
                <legend class="subtitle">Metode pembayaran (simulasi)</legend>
                <div class="options">
                    @foreach (config('hotel.payment_methods') as $key => [$label, $icon])
                        <div>
                            <input type="radio" class="visually-hidden" name="payment_method" id="pay-{{ $key }}" value="{{ $key }}" required @checked($loop->first)>
                            <label for="pay-{{ $key }}" class="w-100"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i>{{ $label }}</label>
                        </div>
                    @endforeach
                </div>
                <p class="muted small mt-2 mb-0">Tidak ada nomor kartu atau rekening yang diminta.</p>
            </fieldset>

            <div class="switch mb-3">
                <input type="checkbox" role="switch" name="agree" id="agree" value="1" required>
                <label for="agree">Saya setuju data ini dikirim ke penyedia hotel.</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Bayar &amp; pesan (simulasi)</button>
        </form>

        <aside class="card-flat">
            <h2 class="subtitle mb-1">{{ $checkout['hotel_name'] }}</h2>
            <p class="muted small">{{ $checkout['hotel_address'] }}</p>
            <p class="mb-2 fw-bold">{{ $checkout['room_name'] }}</p>
            <p class="muted small">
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
@endsection
