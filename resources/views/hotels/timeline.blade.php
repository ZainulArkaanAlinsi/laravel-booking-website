@php
    use App\Models\HotelBooking;

    $today = today();
    $confirmed = $booking->status === HotelBooking::CONFIRMED;
    $stopped = in_array($booking->status, [HotelBooking::CANCELLED, HotelBooking::FAILED], true);
    $date = fn ($day) => $day->locale('id')->isoFormat('D MMM Y');

    $steps = [['done', 'Pesanan dibuat', $booking->created_at?->locale('id')->isoFormat('D MMM Y, HH.mm'), null]];

    if ($stopped) {
        $steps[] = ['stopped', HotelBooking::LABELS[$booking->status], $booking->updated_at?->locale('id')->isoFormat('D MMM Y, HH.mm'),
            $booking->status === HotelBooking::CANCELLED ? 'Pesanan ini tidak berlaku lagi.' : 'Hotel tidak menerima pesanan ini.'];
    } else {
        $steps[] = $confirmed
            ? ['done', 'Dikonfirmasi hotel', null, null]
            : ['active', HotelBooking::LABELS[$booking->status] ?? 'Menunggu hotel', null, 'Tekan "Cek status" di riwayat pesanan untuk memperbarui.'];

        $stayed = $confirmed && $booking->check_in->lte($today);
        $left = $confirmed && $booking->check_out->lt($today);
        $steps[] = [$stayed ? 'done' : ($confirmed ? 'active' : 'todo'), 'Check-in', $date($booking->check_in), $confirmed && ! $stayed ? 'Tunjukkan voucher ini di resepsionis.' : null];
        $steps[] = [$left ? 'done' : 'todo', 'Check-out', $date($booking->check_out), null];
    }
@endphp
<ol class="timeline" aria-label="Status pesanan">
    @foreach ($steps as [$state, $title, $when, $hint])
        <li data-state="{{ $state }}" @if ($state === 'active') aria-current="step" @endif>
            <span class="timeline__dot" aria-hidden="true">
                @if ($state === 'done')<i class="bi bi-check-lg"></i>@elseif ($state === 'stopped')<i class="bi bi-x-lg"></i>@endif
            </span>
            <div>
                <p class="timeline__title">{{ $title }}</p>
                @if ($when)<p class="timeline__when">{{ $when }}</p>@endif
                @if ($hint)<p class="timeline__hint">{{ $hint }}</p>@endif
            </div>
        </li>
    @endforeach
</ol>
