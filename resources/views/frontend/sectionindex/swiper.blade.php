@php
    $photos = [1 => 'Kolam renang di tepi pantai', 3 => 'Gedung hotel saat senja', 4 => 'Kolam renang dan kursi santai', 6 => 'Kolam renang di antara pohon palem'];
@endphp
<section class="section" aria-labelledby="gallery-title">
    <div class="wrap">
        <h2 class="gallery-title reveal" id="gallery-title">Lihat lebih dekat</h2>
        <figure class="viewer reveal">
            <img id="viewer-photo" src="/img/opt/view-1.jpg" alt="{{ $photos[1] }}" loading="lazy">
            <figcaption id="viewer-caption" aria-live="polite">{{ $photos[1] }}</figcaption>
        </figure>
        <div class="viewer-strip" role="group" aria-label="Pilih foto">
            @foreach ($photos as $number => $caption)
                <button type="button" data-photo="/img/opt/view-{{ $number }}.jpg" data-caption="{{ $caption }}"
                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="{{ $caption }}">
                    <img src="/img/opt/view-{{ $number }}.jpg" alt="" loading="lazy">
                </button>
            @endforeach
        </div>
    </div>
</section>
