@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Riwayat pesanan</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <p class="eyebrow">{{ $user->Customer->name }}</p>
        <h1 class="h-page mb-0">Riwayat <em>pesanan.</em></h1>
    </div>

    <div class="wrap pb-5">
        @forelse ($his as $h)
            <article class="panel mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <p class="eyebrow mb-1">{{ $h->created_at?->locale('id')->isoFormat('D MMMM Y, HH.mm') }}</p>
                    <h2 class="h4 mb-1">Invoice {{ $h->invoice }}</h2>
                    <p class="price">Rp {{ number_format($h->price, 0, ',', '.') }}</p>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-3">
                    @if ($h->status == 'Expired')
                        <span class="status status--wait">Kedaluwarsa</span>
                        <a class="btn btn-line" href="/rooms">Pesan lagi</a>
                    @elseif ($h->status == 'Cancelled')
                        <span class="status status--wait">Dibatalkan</span>
                        <a class="btn btn-line" href="/rooms">Pesan lagi</a>
                    @elseif ($h->status == 'Pending' && $h->image == null)
                        <span class="status status--wait">Belum dibayar</span>
                        <a class="btn btn-primary" href="/bayar/{{ $h->transaction_id }}">Bayar sekarang</a>
                        <form action="/history/{{ $h->id }}/cancel" method="post"
                            onsubmit="return confirm('Batalkan pesanan ini?');">
                            @csrf
                            <button type="submit" class="btn btn-link text-danger px-0">Batalkan</button>
                        </form>
                    @elseif ($h->status == 'Pending')
                        <span class="status status--wait">Menunggu konfirmasi</span>
                    @else
                        <span class="status status--done">{{ $h->status }}</span>
                        <a class="btn btn-line" href="/invoice/{{ $h->id }}">Lihat invoice</a>
                    @endif
                </div>
            </article>
        @empty
            <div class="panel">
                <h2 class="h-card">Belum ada pesanan</h2>
                <p class="lead-muted">Pesanan Anda akan muncul di sini.</p>
                <a class="btn btn-primary" href="/rooms">Cari kamar</a>
            </div>
        @endforelse

        <div class="d-flex justify-content-center mt-4">{{ $his->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
