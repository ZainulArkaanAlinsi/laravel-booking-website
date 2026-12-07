@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Bukti pembayaran</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <p class="eyebrow">Invoice #{{ $pay->invoice }}</p>
        <h1 class="h-page mb-0">Kirim bukti <em>pembayaran.</em></h1>
    </div>

    <div class="wrap pb-5">
        <div class="split align-items-start">
            <section class="panel">
                <h2 class="h3 mb-3">Detail pesanan</h2>
                <dl class="summary">
                    <dt>Kamar</dt>
                    <dd>{{ $t->room->type->name }} #{{ $t->room->no }}</dd>
                    <dt>Kapasitas</dt>
                    <dd>{{ $t->room->capacity }} tamu</dd>
                    <dt>Check-in</dt>
                    <dd>{{ $t->check_in->locale('id')->isoFormat('D MMMM Y') }}</dd>
                    <dt>Check-out</dt>
                    <dd>{{ $t->check_out->locale('id')->isoFormat('D MMMM Y') }}</dd>
                    <dt>Lama menginap</dt>
                    <dd>{{ $t->check_in->diffInDays($t->check_out) }} malam</dd>
                    <dt>Metode</dt>
                    <dd>{{ $pay->Methode->nama }}</dd>
                </dl>
                <div class="total">
                    <span class="eyebrow">Total menginap</span>
                    <p class="price">Rp {{ number_format($t->getTotalPrice(), 0, ',', '.') }}</p>
                </div>
                <div class="total">
                    <span class="eyebrow">Transfer sekarang (uang muka)</span>
                    <p class="price">Rp {{ number_format($pay->price, 0, ',', '.') }}</p>
                </div>
                <p class="form-text">Kirim bukti sebelum
                    {{ $pay->deadline()->locale('id')->isoFormat('D MMMM Y, HH.mm') }}
                    {{ $pay->deadline()->format('T') }}. Lewat dari itu pesanan batal.</p>
            </section>

            <section class="panel">
                <p class="eyebrow mb-1">Transfer ke</p>
                <p class="price mb-4">{{ $pay->Methode->no_rek }}</p>

                <form action="/bayar" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $pay->id }}">
                    <label for="image" class="form-label">Bukti transfer</label>
                    <input required type="file" class="form-control @error('image') is-invalid @enderror" name="image"
                        id="image" accept="image/*" aria-describedby="image-help">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <p class="form-text mb-4" id="image-help">Gambar, maksimal 3 MB.</p>
                    <button type="submit" class="btn btn-primary w-100">Kirim bukti</button>
                </form>
            </section>
        </div>
    </div>
@endsection
