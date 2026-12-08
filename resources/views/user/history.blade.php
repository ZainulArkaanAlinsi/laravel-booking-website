@extends('layouts.app')

@section('title', 'Pesanan saya')

@section('content')
    <div class="wrap--narrow head">
        <h1 class="title">Pesanan saya</h1>
    </div>

    <div class="wrap--narrow block d-grid gap-3">
        @forelse ($bookings as $b)
            <article class="card-flat">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <p class="muted small mb-1">{{ $b->check_in->locale('id')->isoFormat('D MMM') }} – {{ $b->check_out->locale('id')->isoFormat('D MMM Y') }}</p>
                    <span class="status status--{{ $b->status }}">{{ \App\Models\HotelBooking::LABELS[$b->status] ?? $b->status }}</span>
                </div>
                <h2 class="subtitle mb-1">{{ $b->hotel_name }}</h2>
                <p class="muted small mb-2">{{ $b->room_name }}{{ $b->provider_booking_id ? ' · Kode ' . $b->provider_booking_id : '' }}</p>
                <p class="price">Rp {{ number_format($b->price, 0, ',', '.') }}</p>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <a class="btn btn-line btn-sm" href="/hotel-bookings/{{ $b->id }}">Lihat voucher</a>
                    @if (in_array($b->status, ['UNKNOWN', 'PROCESSING']))
                        <form action="/hotel-bookings/{{ $b->id }}/refresh" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">Cek status</button>
                        </form>
                    @elseif ($b->status === 'CONFIRMED')
                        <form action="/hotel-bookings/{{ $b->id }}/cancel" method="POST" class="ms-auto"
                            data-confirm="{{ $b->refundable ? 'Batalkan pesanan hotel ini?' : 'Tarif ini tidak bisa direfund. Tetap batalkan?' }}">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm text-danger">Batalkan</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="card-flat">
                <h2 class="subtitle">Belum ada pesanan</h2>
                <p class="muted">Cari hotel, pilih kamar, lalu pesan. Pesanan muncul di sini.</p>
                <a class="btn btn-primary" href="/hotels">Cari hotel</a>
            </div>
        @endforelse
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>
@endsection
