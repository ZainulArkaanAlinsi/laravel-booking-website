@foreach ($hotelBookings as $b)
    <article class="ticket {{ in_array($b->status, ['CANCELLED', 'FAILED']) ? 'ticket--off' : '' }}">
        <div class="ticket__main">
            <p class="eyebrow mb-1">Hotel &middot; {{ $b->check_in->locale('id')->isoFormat('D MMM') }} – {{ $b->check_out->locale('id')->isoFormat('D MMM Y') }}</p>
            <h2 class="h5 mb-1">{{ $b->hotel_name }}</h2>
            <p class="small lead-muted mb-1">{{ $b->room_name }}{{ $b->provider_booking_id ? ' · Kode ' . $b->provider_booking_id : '' }}</p>
            <p class="price">Rp {{ number_format($b->price, 0, ',', '.') }}</p>
        </div>
        <div class="ticket__stub">
            <span class="status {{ $b->status === 'CONFIRMED' ? 'status--done' : 'status--wait' }}">{{ \App\Models\HotelBooking::LABELS[$b->status] ?? $b->status }}</span>
            @if (in_array($b->status, ['UNKNOWN', 'PROCESSING']))
                <form action="/hotel-bookings/{{ $b->id }}/refresh" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-line btn-sm">Cek status</button>
                </form>
            @elseif ($b->status === 'CONFIRMED')
                <form action="/hotel-bookings/{{ $b->id }}/cancel" method="POST"
                    onsubmit="return confirm('{{ $b->refundable ? 'Batalkan pesanan hotel ini?' : 'Tarif ini tidak bisa direfund. Tetap batalkan?' }}');">
                    @csrf
                    <button type="submit" class="btn btn-link text-danger px-0">Batalkan</button>
                </form>
            @endif
        </div>
    </article>
@endforeach
