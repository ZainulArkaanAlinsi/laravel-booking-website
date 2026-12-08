@extends('layouts.app')

@section('content')
    <div class="wrap head">
        <h1 class="title mb-3">Mau menginap<br>di mana?</h1>
        @if ($configured)
            @include('hotels.form', ['action' => '/hotels', 'button' => 'Cari hotel'])
        @else
            <div class="card-flat">
                <h2 class="subtitle">Pencarian hotel belum aktif</h2>
                <p class="muted mb-0">Layanan data hotel belum dikonfigurasi.</p>
            </div>
        @endif
    </div>

    <section class="wrap block" aria-labelledby="popular-title">
        <h2 class="subtitle mb-1" id="popular-title">Tujuan populer</h2>
        <p class="muted small">Harga untuk 1 malam, dua minggu lagi, 2 dewasa.</p>
        <ul class="cities">
            @foreach ($popular as $city => $region)
                <li>
                    <a href="/hotels?{{ http_build_query(['city' => $city] + $stay) }}">
                        <span><strong>{{ $city }}</strong><small>{{ $region }}</small></span>
                        <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <section class="wrap block" aria-labelledby="how-title">
        <h2 class="subtitle" id="how-title">Yang asli, yang simulasi</h2>
        <div class="notes">
            <p><strong>Hotel dan harga.</strong> Nama, alamat, foto, fasilitas, dan tarif diambil dari penyedia data hotel, saat ini lingkungan uji.</p>
            <p><strong>Pemesanan.</strong> Dikirim ke penyedia dalam mode uji, jadi tidak ada kamar yang benar-benar dipesan.</p>
            <p><strong>Pembayaran.</strong> Hanya simulasi. Tidak ada nomor kartu yang diminta dan tidak ada uang yang ditagih.</p>
        </div>
    </section>
@endsection
