<section class="place" aria-labelledby="contact-title">
    <iframe title="Peta lokasi hotel" src="{{ config('hotel.map_embed') }}" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    <div class="place__card reveal">
        <h2 id="contact-title">{{ config('hotel.name') }}</h2>
        <p>{{ config('hotel.address') }}</p>
        <div class="place__actions">
            <a href="tel:{{ preg_replace('/[^+0-9]/', '', config('hotel.phone')) }}"><i class="bi bi-telephone-fill" aria-hidden="true"></i>Telepon</a>
            <a href="mailto:{{ config('hotel.email') }}"><i class="bi bi-envelope-fill" aria-hidden="true"></i>Email</a>
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode(config('hotel.address')) }}" target="_blank" rel="noopener"><i class="bi bi-sign-turn-right-fill" aria-hidden="true"></i>Rute</a>
        </div>
    </div>
</section>
