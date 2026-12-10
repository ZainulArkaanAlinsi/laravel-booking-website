@extends('layouts.app')

@section('title', 'Konfirmasi pesanan')

@section('content')
    @include('art.banner', ['title' => 'Konfirmasi pesanan', 'sub' => 'Tinggal satu langkah lagi', 'motif' => 'sea', 'colour' => '#c2410c'])
    <div class="wrap pt-3">
        @include('hotels.steps', ['step' => 2])
        @include('hotels.demo-note')
    </div>

    <div class="wrap block two checkout">
        <form action="/hotel-book" method="POST" data-loading="Memproses…">
            @csrf
            <h2 class="subtitle"><i class="bi bi-person-vcard head-icon" aria-hidden="true"></i>Data tamu</h2>
            <div class="group mb-4">
                @foreach ([
                    ['first_name', 'Nama depan', 'text', 'given-name', \Illuminate\Support\Str::before($user->Customer->name ?? '', ' ')],
                    ['last_name', 'Nama belakang', 'text', 'family-name', trim(strstr($user->Customer->name ?? '', ' ') ?: '')],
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
            <div class="pay-bar">
                <button type="submit" class="btn btn-primary btn-pay w-100"><i class="bi bi-lock-fill" aria-hidden="true"></i> Bayar &amp; pesan (simulasi)</button>
            </div>
        </form>

        <aside class="summary">
            @include('art.scene', ['motif' => 'city'])
            <div class="summary__body">
            <h2 class="subtitle mb-1">{{ $checkout['hotel_name'] }}</h2>
            <p class="muted small">{{ $checkout['hotel_address'] }}</p>
            <p class="mb-2 fw-bold">{{ $checkout['room_name'] }}</p>
            <p class="muted small">
                {{ \Carbon\Carbon::parse($checkout['check_in'])->locale('id')->isoFormat('D MMM Y') }} –
                {{ \Carbon\Carbon::parse($checkout['check_out'])->locale('id')->isoFormat('D MMM Y') }},
                {{ $checkout['adults'] }} dewasa
            </p>
            @php($nights = max(1, (int) round(abs(\Carbon\Carbon::parse($checkout['check_in'])->diffInDays(\Carbon\Carbon::parse($checkout['check_out']))))))
            <dl class="bill">
                <div><dt>Kamar, {{ $nights }} malam</dt><dd>Rp {{ number_format($checkout['price'], 0, ',', '.') }}</dd></div>
                @if ($extras > 0)
                    <div><dt>Dibayar terpisah di hotel</dt><dd>+ Rp {{ number_format($extras, 0, ',', '.') }}</dd></div>
                @endif
                <div class="bill__total"><dt>Total (simulasi)</dt><dd>Rp {{ number_format($checkout['price'], 0, ',', '.') }}</dd></div>
            </dl>
            <p class="small mb-0">{{ $checkout['refundable'] ? 'Bisa dibatalkan sesuai ketentuan hotel.' : 'Tidak bisa direfund.' }}</p>
            @if ($priceChanged || $termsChanged)
                <div class="alert alert-warning mt-3 mb-0" role="alert">
                    {{ $priceChanged ? 'Harga berubah sejak pencarian.' : '' }} {{ $termsChanged ? 'Ketentuan berubah.' : '' }} Periksa lagi sebelum memesan.
                </div>
            @endif
            </div>
        </aside>
    </div>
@endsection
