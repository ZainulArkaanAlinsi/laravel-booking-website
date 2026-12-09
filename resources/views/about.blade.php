@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
    <div class="wrap--narrow head">
        <h1 class="title">Tentang proyek ini</h1>
    </div>
    <div class="wrap--narrow block">
        <p>{{ config('hotel.name') }} adalah konsep aplikasi pemesanan hotel untuk portofolio. Bukan agen perjalanan resmi dan tidak menerima pembayaran.</p>
        <h2 class="subtitle mt-4">Data hotel</h2>
        <p>Nama, alamat, foto, fasilitas, dan tarif berasal dari LiteAPI (Nuitee). Dengan kunci uji, tarif dan pemesanan adalah simulasi dari penyedia. Informasi yang tidak dikirim penyedia ditampilkan sebagai "Tidak tersedia".</p>
        <h2 class="subtitle mt-4">Pembayaran</h2>
        <p>Selalu simulasi. Aplikasi tidak meminta nomor kartu atau rekening.</p>
        <h2 class="subtitle mt-4">Data kamu</h2>
        <p>Nama, email, dan telepon yang diisi saat memesan dikirim ke penyedia hotel dalam mode uji. Pakai data contoh bila ragu.</p>
        <h2 class="subtitle mt-4">Direktori penginapan</h2>
        <p>Direktori berasal dari snapshot OpenStreetMap: nama, jenis, lokasi, dan kontak bila ada. Tanpa harga dan belum bisa dipesan. Data © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">kontributor OpenStreetMap</a>, tersedia di bawah lisensi ODbL.</p>
        <h2 class="subtitle mt-4">Peta</h2>
        <p>Peta dari OpenStreetMap.</p>
        <p><a href="/studi-kasus">Baca studi kasusnya</a></p>
    </div>
@endsection
