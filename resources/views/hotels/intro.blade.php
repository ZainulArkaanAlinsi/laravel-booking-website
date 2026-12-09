{{-- First-visit introduction. Shown by app.js once per browser, or with ?intro=1. --}}
<div class="intro" id="intro" role="dialog" aria-modal="true" aria-labelledby="intro-title" hidden>
    <div class="intro__sheet">
        <h2 class="visually-hidden" id="intro-title">Kenalan dengan Booking Aja</h2>
        <ol class="intro__slides" id="intro-slides">
            <li class="intro__slide" style="--c: #c2410c">
                <div class="intro__art"><i class="bi bi-search-heart" aria-hidden="true"></i></div>
                <h3>Hotel asli, harga asli</h3>
                <p>Cari di Bali, Jogja, sampai Labuan Bajo. Nama, foto, dan tarif datang langsung dari penyedia hotel.</p>
            </li>
            <li class="intro__slide" style="--c: #2f8f6b">
                <div class="intro__art"><i class="bi bi-map" aria-hidden="true"></i></div>
                <h3>18 ribu penginapan di peta</h3>
                <p>Homestay, vila, sampai hostel dari Sabang sampai Merauke. Lihat di peta, telepon, atau buka rutenya.</p>
            </li>
            <li class="intro__slide" style="--c: #d99a1e">
                <div class="intro__art"><i class="bi bi-heart" aria-hidden="true"></i></div>
                <h3>Simpan yang kamu suka</h3>
                <p>Tekan ikon hati untuk menyimpan hotel. Yang terakhir kamu lihat juga muncul lagi di beranda.</p>
            </li>
            <li class="intro__slide" style="--c: #3159a6">
                <div class="intro__art"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
                <h3>Bayar cuma simulasi</h3>
                <p>Ini proyek portofolio. Pemesanan masuk ke mode uji penyedia, tidak ada uang yang ditagih.</p>
            </li>
        </ol>
        <div class="intro__dots" id="intro-dots" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
        <div class="intro__actions">
            <button type="button" class="btn btn-link text-muted" data-intro-close>Lewati</button>
            <button type="button" class="btn btn-primary" id="intro-next">Lanjut</button>
        </div>
    </div>
</div>
