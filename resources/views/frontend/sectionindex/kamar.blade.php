<section class="section" aria-labelledby="rooms-title">
    <div class="wrap">
        <div class="mb-5 reveal">
            <p class="eyebrow">Kamar</p>
            <h2 class="h-section" id="rooms-title">Pilih ruang<br><em>untuk beristirahat.</em></h2>
        </div>

        <div class="stack-rooms">
            @foreach ($room as $r)
                <article class="split reveal {{ $loop->even ? 'split--flip' : '' }}">
                    <a class="frame" href="/rooms/{{ $r->no }}" tabindex="-1" aria-hidden="true">
                        <img class="photo" src="{{ $r->photo_url }}" alt="" loading="lazy">
                    </a>
                    <div>
                        <p class="eyebrow">Hingga {{ $r->capacity }} tamu</p>
                        <h3 class="h-card">{{ $r->type->name }} #{{ $r->no }}</h3>
                        <ul class="meta-list mb-3">
                            @foreach (array_merge($r->layout_list, $r->amenity_list) as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                        <p class="price mb-3">Rp {{ number_format($r->price, 0, ',', '.') }} <small>/ malam</small></p>
                        <a class="btn btn-line" href="/rooms/{{ $r->no }}">Lihat kamar
                            <span class="visually-hidden">{{ $r->no }}</span></a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a class="btn btn-primary" href="/rooms">Semua kamar</a>
        </div>
    </div>
</section>
