@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @include('art.banner', ['title' => 'Dashboard', 'sub' => 'Pesanan dan pengguna', 'motif' => 'city', 'colour' => '#1f2a44'])
    <div class="wrap pt-3 pb-2">
        <nav class="segmented" aria-label="Menu admin">
            <a href="/dashboard" aria-current="page">Pesanan</a>
            <a href="/dashboard/user">Pengguna</a>
        </nav>
    </div>

    <div class="wrap block">
        <div class="stats mb-4">
            @foreach ([
                ['Pesanan', $total, 'journal-check', '#2563eb'],
                ['Terkonfirmasi', $confirmed, 'check-circle', '#16a34a'],
                ['Perlu dicek', $attention, 'exclamation-triangle', '#d97706'],
                ['Nilai simulasi', 'Rp ' . number_format($value, 0, ',', '.'), 'cash-stack', '#c2410c'],
                ['Pengguna', $users, 'people', '#7c3aed'],
            ] as [$label, $number, $icon, $colour])
                <div class="stat reveal" style="--c: {{ $colour }}">
                    <i class="bi bi-{{ $icon }}" aria-hidden="true"></i>
                    <strong>{{ $number }}</strong>
                    <span>{{ $label }}</span>
                </div>
            @endforeach
        </div>

        @if ($total)
            @php($share = (int) round($confirmed / $total * 100))
            <div class="card-flat mb-4">
                <div class="d-flex justify-content-between small fw-bold mb-2"><span>Tingkat terkonfirmasi</span><span>{{ $share }}%</span></div>
                <div class="meter" role="img" aria-label="{{ $share }} persen pesanan terkonfirmasi"><span style="width: {{ $share }}%"></span></div>
            </div>
        @endif

        <h2 class="subtitle">Pesanan terbaru</h2>
        @if ($bookings->isEmpty())
            <div class="card-flat"><p class="muted mb-0">Belum ada pesanan.</p></div>
        @else
            <div class="table-card table-card--stack">
                <table class="table align-middle">
                    <thead>
                        <tr><th>Tamu</th><th>Hotel</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $b)
                            <tr>
                                <td data-label="Tamu"><span class="initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($b->guest_name, 0, 1)) }}</span>{{ $b->guest_name }}</td>
                                <td data-label="Hotel">{{ \Illuminate\Support\Str::limit($b->hotel_name, 40) }}</td>
                                <td data-label="Tanggal">{{ $b->check_in->format('d/m') }} – {{ $b->check_out->format('d/m/Y') }}</td>
                                <td class="text-end" data-label="Total">Rp {{ number_format($b->price, 0, ',', '.') }}</td>
                                <td data-label="Status"><span class="status status--{{ $b->status }}">{{ \App\Models\HotelBooking::LABELS[$b->status] ?? $b->status }}</span></td>
                                <td><a href="/hotel-bookings/{{ $b->id }}">Lihat</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
@endsection
