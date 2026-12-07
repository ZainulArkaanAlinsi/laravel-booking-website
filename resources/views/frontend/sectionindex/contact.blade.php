<section class="section section--cream" aria-labelledby="contact-title">
    <div class="wrap split split--wide">
        <div class="frame reveal">
            <iframe class="w-100 h-100 border-0" title="Peta lokasi hotel"
                src="{{ config('hotel.map_embed') }}"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
        <div class="reveal">
            <p class="eyebrow">Lokasi</p>
            <h2 class="h-section" id="contact-title">Temukan <em>kami.</em></h2>
            <p class="lead-muted">{{ config('hotel.address') }}</p>
            <p><a href="tel:{{ preg_replace('/[^+0-9]/', '', config('hotel.phone')) }}">{{ config('hotel.phone') }}</a></p>
            <a class="btn btn-line" href="/contact">Kontak</a>
        </div>
    </div>
</section>
