@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Konfirmasi pesanan</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <p class="eyebrow">Pemesanan</p>
        <h1 class="h-page mb-0">Periksa <em>pesanan Anda.</em></h1>
    </div>

    <div class="wrap pb-5">
        <div class="split split--wide align-items-start">
            <form method="POST" action="/order/post" class="panel">
                @csrf
                <input type="hidden" name="customer" value="{{ $customer->id }}">
                <input type="hidden" name="room" value="{{ $room->id }}">
                <input type="hidden" name="check_in" value="{{ $stayfrom }}">
                <input type="hidden" name="check_out" value="{{ $stayuntil }}">
                <input type="hidden" name="how_long" value="{{ $dayDifference }}">
                <input type="hidden" name="total_price" value="{{ $total }}">
                <input type="hidden" name="price" value="{{ $room->price }}">

                <h2 class="h3 mb-3">Detail menginap</h2>
                <dl class="summary">
                    <dt>Kamar</dt>
                    <dd>{{ $room->type->name }} #{{ $room->no }}</dd>
                    <dt>Kapasitas</dt>
                    <dd>{{ $room->capacity }} tamu</dd>
                    <dt>Check-in</dt>
                    <dd>{{ $stayfrom->locale('id')->isoFormat('D MMMM Y') }}</dd>
                    <dt>Check-out</dt>
                    <dd>{{ $stayuntil->locale('id')->isoFormat('D MMMM Y') }}</dd>
                    <dt>Lama menginap</dt>
                    <dd>{{ $dayDifference }} malam</dd>
                    <dt>Harga per malam</dt>
                    <dd>Rp {{ number_format($room->price, 0, ',', '.') }}</dd>
                </dl>
                <div class="total">
                    <span class="eyebrow">Total</span>
                    <p class="price">Rp {{ number_format($total, 0, ',', '.') }}</p>
                </div>
                <div class="total">
                    <span class="eyebrow">Uang muka 50% (dibayar sekarang)</span>
                    <p class="price">Rp {{ number_format($downPayment, 0, ',', '.') }}</p>
                </div>
                <p class="form-text">Sisa dibayar di hotel. Pesanan batal jika bukti transfer tidak dikirim dalam 24 jam.</p>

                <div class="my-4">
                    <label class="form-label" for="paymentmethod">Metode pembayaran</label>
                    <select name="payment_method_id" class="form-select" id="paymentmethod">
                        @foreach ($paymentmet as $pay)
                            <option value="{{ $pay->id }}">{{ $pay->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">Bayar uang muka</button>
            </form>

            <aside class="panel" aria-label="Data pemesan">
                <h2 class="h3 mb-3">Data pemesan</h2>
                <dl class="summary">
                    <dt>Nama</dt>
                    <dd>{{ $customer->name }}</dd>
                    <dt>NIK</dt>
                    <dd>{{ $customer->nik ?? '-' }}</dd>
                    <dt>Telepon</dt>
                    <dd>{{ $customer->User && $customer->User->telp ? '0' . $customer->User->telp : '-' }}</dd>
                    <dt>Alamat</dt>
                    <dd>{{ $customer->address }}</dd>
                </dl>
                @if (!$customer->nik)
                    <p class="mt-3 mb-2" role="alert">NIK belum diisi. Pesanan belum bisa dikirim.</p>
                    <a class="btn btn-line" href="/myaccount">Lengkapi data</a>
                @endif
            </aside>
        </div>
    </div>
@endsection
