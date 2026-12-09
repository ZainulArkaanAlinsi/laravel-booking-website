@php($link = '/hotels/' . $hotel['id'] . '?' . http_build_query($stayQuery))
<div class="hotel-item reveal">
<a class="hotel" href="{{ $link }}">
    <span class="hotel__photo">
        @if (! empty($hotel['main_photo']))
            <img src="{{ $hotel['main_photo'] }}" alt="" loading="lazy">
        @else
            <i class="bi bi-building" aria-hidden="true"></i>
        @endif
        @if (! empty($hotel['rating']))
            <span class="hotel__score">
                <i class="bi bi-star-fill" aria-hidden="true"></i> {{ $hotel['rating'] }}
                @if (! empty($hotel['review_count']))
                    <small>({{ number_format($hotel['review_count'], 0, ',', '.') }} ulasan)</small>
                @endif
            </span>
        @endif
    </span>
    <span class="hotel__body">
        @if (! empty($hotel['stars']))
            <span class="stars" aria-label="Bintang {{ (int) $hotel['stars'] }}">{{ str_repeat('★', min(5, (int) $hotel['stars'])) }}</span>
        @endif
        <h2>{{ $hotel['name'] }}</h2>
        <span class="hotel__address"><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $hotel['address'] ?? '' }}</span>
        <span class="hotel__foot">
            <span><small>Total menginap</small><span class="price">Rp {{ number_format($hotel['offer']['price'], 0, ',', '.') }}</span></span>
            <span class="hotel__go" aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
        </span>
    </span>
</a>
<button type="button" class="fav" aria-pressed="false" aria-label="Simpan {{ $hotel['name'] }}"
    data-fav="{{ json_encode(['id' => $hotel['id'], 'name' => $hotel['name'], 'photo' => $hotel['main_photo'] ?? null, 'place' => $hotel['address'] ?? null, 'rating' => $hotel['rating'] ?? null, 'url' => $link]) }}">
    <i class="bi bi-heart" aria-hidden="true"></i>
</button>
</div>
