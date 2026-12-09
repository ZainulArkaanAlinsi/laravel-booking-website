@extends('layouts.app')

@section('title', 'Studi kasus')

@php
    $decisions = [
        ['Data asli, pembayaran simulasi', 'Hotel, foto, tarif, dan pemesanan uji datang dari LiteAPI. Pembayaran tidak pernah meminta nomor kartu, jadi aman dipamerkan tanpa izin usaha travel.'],
        ['Harga tidak boleh turun di kasir', 'Tarif prebook penyedia bisa lebih rendah dari harga jual minimum. Kasir memakai harga yang lebih tinggi dari keduanya, dan memberi tanda bila harga naik.'],
        ['Harga dari server, bukan browser', 'Halaman hanya membawa kunci acak 40 karakter. Penawaran asli disimpan di server, jadi harga tidak bisa diubah dari form.'],
        ['Dua sumber data, peran berbeda', 'LiteAPI untuk yang bisa dipesan. OpenStreetMap untuk direktori penginapan se-Indonesia yang belum punya tarif, diberi label jelas.'],
        ['Mobile dulu, terasa seperti aplikasi', 'Tab bar bawah, grup isian gaya iOS, bottom sheet saringan. Dicek dari layar 320 px sampai 1920 px.'],
        ['Murah dijalankan', 'Satu container Docker dengan SQLite di Render paket gratis. Data demo boleh hilang saat server tidur; data hotel diambil ulang.'],
    ];
    $cases = [
        ['Cari', 'Tamu mencari kota, pulau, atau julukan (Jogja, Bali) dengan tanggal dan jumlah tamu, lalu menyaring harga, bintang, dan rating.'],
        ['Bandingkan', 'Tamu membuka hotel: galeri, fasilitas, peta, dan pilihan kamar dengan biaya tambahan yang dibayar di hotel.'],
        ['Pesan', 'Tamu masuk, mengisi data, memilih cara bayar simulasi, lalu mendapat voucher dengan kode pesanan.'],
        ['Batal', 'Tamu membatalkan pesanan yang bisa dibatalkan, status ikut berubah di penyedia.'],
        ['Jelajah', 'Siapa pun menjelajah direktori penginapan per kota atau jenis, tanpa akun.'],
        ['Kelola', 'Admin melihat pesanan, nilai simulasi, dan mengelola akun tamu. Admin tidak bisa menghapus admin.'],
    ];
@endphp

@section('content')
    @include('art.banner', ['title' => 'Studi kasus Booking Aja', 'sub' => 'Marketplace penginapan Indonesia untuk portofolio', 'motif' => 'temple', 'colour' => '#c2410c'])

    <div class="wrap block case">
        <section class="case__lead">
            <p class="case__kicker">Masalah</p>
            <h2>Situs booking contoh biasanya memakai data palsu, jadi tidak membuktikan apa-apa.</h2>
            <p class="muted">Tujuan Booking Aja: alur pemesanan hotel yang utuh dengan data penginapan Indonesia yang nyata, tapi tanpa risiko uang sungguhan. Ditambah identitas lokal yang langsung dikenali: motif kawung, garis tenun, julukan kota, dan bahasa sehari-hari.</p>
        </section>

        <section>
            <p class="case__kicker">Keputusan</p>
            <div class="case__grid">
                @foreach ($decisions as [$title, $body])
                    <article class="card-flat"><h3>{{ $title }}</h3><p class="muted mb-0">{{ $body }}</p></article>
                @endforeach
            </div>
        </section>

        <section>
            <p class="case__kicker">Use case</p>
            <ol class="case__steps">
                @foreach ($cases as [$title, $body])
                    <li><strong>{{ $title }}</strong><span class="muted">{{ $body }}</span></li>
                @endforeach
            </ol>
            <p class="small muted">Setiap use case punya test otomatis. Daftar lengkap ada di <a href="https://github.com/ZainulArkaanAlinsi/laravel-booking-website/blob/main/docs/use-cases.md" target="_blank" rel="noopener">docs/use-cases.md</a>.</p>
        </section>

        <section>
            <p class="case__kicker">Arsitektur</p>
            <div class="case__flow" role="img" aria-label="Browser ke Laravel, Laravel ke LiteAPI dan SQLite, direktori dari OpenStreetMap">
                <span>Browser</span><i class="bi bi-arrow-right" aria-hidden="true"></i>
                <span>Laravel 12 · Blade</span><i class="bi bi-arrow-right" aria-hidden="true"></i>
                <span>LiteAPI<small>tarif & pemesanan uji</small></span>
                <span>SQLite<small>akun, pesanan, direktori</small></span>
                <span>OpenStreetMap<small>snapshot direktori</small></span>
            </div>
            <p class="small muted mt-2">PHP 8.4, Bootstrap 5.3, Vite, Docker, Render, GitHub Actions menjalankan test di setiap push.</p>
        </section>

        <section>
            <p class="case__kicker">Batasan yang jujur</p>
            <ul class="muted">
                <li>Tarif dan pemesanan memakai lingkungan uji penyedia. Tidak ada kamar yang benar-benar dipesan.</li>
                <li>Direktori OpenStreetMap tidak punya harga atau foto, dan cakupannya tidak merata di daerah kecil.</li>
                <li>Di paket gratis, akun dan pesanan demo hilang saat server tidur atau restart.</li>
            </ul>
        </section>

        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-primary" href="/hotels">Coba cari hotel</a>
            <a class="btn btn-line" href="https://github.com/ZainulArkaanAlinsi/laravel-booking-website" target="_blank" rel="noopener">Lihat kode</a>
        </div>
    </div>
@endsection
