<div class="gallery-grid">
    @foreach (config('hotel.facilities') as $facility)
        <figure class="m-0 reveal">
            <div class="frame frame--tall mb-3">
                <img class="photo" src="/frontend/img/fasilitas/{{ $facility['img'] }}" alt="" loading="lazy">
            </div>
            <figcaption>
                <h3 class="h4 mb-1">{{ $facility['name'] }}</h3>
                <p class="lead-muted small mb-0">{{ $facility['text'] }}</p>
            </figcaption>
        </figure>
    @endforeach
</div>
