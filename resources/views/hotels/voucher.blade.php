@extends('layouts.app')

@section('title', 'Voucher ' . $booking->hotel_name)

@section('content')
    <div class="wrap--narrow block">
        @if ($booking->status === 'CONFIRMED')
            <div class="done no-print">
                <svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="29"/><path d="m19 33 9 9 18-19"/></svg>
                <h2>Pesanan siap</h2>
            </div>
        @endif
        <p class="note" role="note"><i class="bi bi-info-circle-fill" aria-hidden="true"></i> Voucher simulasi untuk proyek portofolio. Bukan bukti pembayaran dan tidak berlaku di hotel.</p>

        <article class="voucher">
            <div class="voucher__top motif">
                @include('art.scene', ['motif' => 'sea'])
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    @include('brand.logo')
                    <span class="status status--{{ $booking->status }}">{{ \App\Models\HotelBooking::LABELS[$booking->status] ?? $booking->status }}</span>
                </div>
                <p class="muted small mb-0">Kode pesanan (mode uji)</p>
                <p class="voucher__code mb-0">{{ $booking->provider_booking_id ?? 'Belum ada' }}</p>
            </div>
            <div>
                <h1 class="subtitle mb-1">{{ $booking->hotel_name }}</h1>
                <p class="muted small mb-1">{{ $booking->hotel_address }}</p>
                @if ($booking->hotel_phone)
                    <p class="small mb-0"><i class="bi bi-telephone" aria-hidden="true"></i> {{ $booking->hotel_phone }}</p>
                @endif
            </div>
            <div>
                <dl class="facts mb-0">
                    @foreach ([
                        'Check-in' => $booking->check_in->locale('id')->isoFormat('dddd, D MMM Y') . ($booking->checkin_time ? ' · ' . $booking->checkin_time : ''),
                        'Check-out' => $booking->check_out->locale('id')->isoFormat('dddd, D MMM Y') . ($booking->checkout_time ? ' · ' . $booking->checkout_time : ''),
                        'Kamar' => $booking->room_name,
                        'Tamu' => $booking->guest_name . ' · ' . $booking->adults . ' dewasa',
                        'Pembayaran' => (config('hotel.payment_methods')[$booking->payment_method][0] ?? '-') . ' (simulasi)',
                        'Total' => 'Rp ' . number_format($booking->price, 0, ',', '.'),
                    ] as $label => $value)
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </article>

        <h2 class="subtitle mt-4">Status</h2>
        @include('hotels.timeline')

        <div class="d-flex gap-2 mt-3 no-print">
            <a class="btn btn-line" href="{{ Auth::id() === $booking->user_id ? '/history' : '/dashboard' }}">Kembali</a>
            <button type="button" class="btn btn-primary" data-print>Cetak</button>
        </div>
    </div>
@endsection
