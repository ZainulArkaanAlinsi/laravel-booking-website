<article class="lodge">
    <div class="lodge__top">
        <span class="lodge__kind">{{ $lodging->kindLabel() }}</span>
        @if ($lodging->stars)
            <span class="stars" aria-label="{{ $lodging->stars }} bintang">{{ str_repeat('★', $lodging->stars) }}</span>
        @endif
    </div>
    <h3 class="lodge__name">{{ $lodging->name }}</h3>
    <p class="lodge__where"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $lodging->address ?: $lodging->place }}</p>
    <div class="lodge__links">
        <a href="{{ $lodging->mapUrl() }}" target="_blank" rel="noopener">Lihat di peta</a>
        @if ($lodging->phone)
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $lodging->phone) }}">Telepon</a>
        @endif
        @if ($lodging->websiteUrl())
            <a href="{{ $lodging->websiteUrl() }}" target="_blank" rel="noopener nofollow">Situs</a>
        @endif
    </div>
</article>
