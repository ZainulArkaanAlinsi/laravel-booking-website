<section class="section rail-section" aria-labelledby="rooms-title">
    <div class="wrap rail-head reveal">
        <div>
            <p class="eyebrow">Kamar</p>
            <h2 class="h-section mb-0" id="rooms-title">Pilih ruang<br><em>untuk beristirahat.</em></h2>
        </div>
        <div class="rail-nav">
            <button type="button" data-rail="-1" aria-label="Kamar sebelumnya"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
            <button type="button" data-rail="1" aria-label="Kamar berikutnya"><i class="bi bi-arrow-right" aria-hidden="true"></i></button>
        </div>
    </div>

    <ul class="rail" id="room-rail">
        @foreach ($room as $r)
            <li>
                <a class="poster" href="/rooms/{{ $r->no }}">
                    <img src="{{ $r->photo_url }}" alt="" loading="lazy">
                    <span class="poster__chip">Hingga {{ $r->capacity }} tamu</span>
                    <span class="poster__info">
                        <strong>{{ $r->type->name }} #{{ $r->no }}</strong>
                        <span>{{ implode(' · ', array_slice($r->amenity_list, 0, 3)) }}</span>
                        <span class="poster__price">Rp {{ number_format($r->price, 0, ',', '.') }}<small> / malam</small></span>
                    </span>
                </a>
            </li>
        @endforeach
        <li>
            <a class="poster poster--more" href="/rooms">
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                <strong>Semua kamar</strong>
            </a>
        </li>
    </ul>
</section>
