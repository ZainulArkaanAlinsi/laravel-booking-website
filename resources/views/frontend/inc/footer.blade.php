<footer class="site-footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <p class="brand mb-2">Booking-Aj</p>
                <p class="mb-0">Cari kamar, pilih tanggal, lalu pesan.</p>
            </div>
            <div>
                <p class="eyebrow">Jelajahi</p>
                <ul class="list-unstyled mb-0">
                    <li><a href="/">Beranda</a></li>
                    <li><a href="/rooms">Kamar</a></li>
                    <li><a href="/facilities">Fasilitas</a></li>
                    <li><a href="/about">Tentang</a></li>
                    <li><a href="/contact">Kontak</a></li>
                </ul>
            </div>
            <div>
                <p class="eyebrow">Hubungi kami</p>
                <ul class="list-unstyled mb-0">
                    <li>{{ config('hotel.address') }}</li>
                    <li><a href="tel:{{ preg_replace('/[^+0-9]/', '', config('hotel.phone')) }}">{{ config('hotel.phone') }}</a></li>
                    <li><a href="mailto:{{ config('hotel.email') }}">{{ config('hotel.email') }}</a></li>
                </ul>
            </div>
        </div>
        <p class="footer-mark" aria-hidden="true">{{ config('hotel.name') }}</p>
        <p class="footer-note mb-0">&copy; {{ date('Y') }} Time Finally Project.</p>
    </div>
</footer>
