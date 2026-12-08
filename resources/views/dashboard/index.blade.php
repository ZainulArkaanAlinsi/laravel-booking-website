@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="wrap head">
        <h1 class="title mb-3">Dashboard</h1>
        <nav class="segmented" aria-label="Menu admin">
            <a href="/dashboard" aria-current="page">Pesanan</a>
            <a href="/dashboard/user">Pengguna</a>
        </nav>
    </div>

    <div class="wrap block">
        <div class="stats mb-4">
            @foreach ([
                'Pesanan' => $total,
                'Terkonfirmasi' => $confirmed,
                'Perlu dicek' => $attention,
                'Nilai simulasi' => 'Rp ' . number_format($value, 0, ',', '.'),
                'Pengguna' => $users,
            ] as $label => $number)
                <div class="card-flat"><span class="muted small">{{ $label }}</span><strong>{{ $number }}</strong></div>
            @endforeach
        </div>

        <h2 class="subtitle">Pesanan terbaru</h2>
        @if ($bookings->isEmpty())
            <div class="card-flat"><p class="muted mb-0">Belum ada pesanan.</p></div>
        @else
            <div class="table-card">
                <table class="table align-middle">
                    <thead>
                        <tr><th>Tamu</th><th>Hotel</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $b)
                            <tr>
                                <td>{{ $b->guest_name }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($b->hotel_name, 40) }}</td>
                                <td>{{ $b->check_in->format('d/m') }} – {{ $b->check_out->format('d/m/Y') }}</td>
                                <td class="text-end">Rp {{ number_format($b->price, 0, ',', '.') }}</td>
                                <td><span class="status status--{{ $b->status }}">{{ \App\Models\HotelBooking::LABELS[$b->status] ?? $b->status }}</span></td>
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
