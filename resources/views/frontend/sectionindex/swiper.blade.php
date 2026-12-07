<section class="section" aria-labelledby="gallery-title">
    <div class="wrap">
        <div class="mb-5 reveal">
            <p class="eyebrow">Galeri</p>
            <h2 class="h-section" id="gallery-title">Lihat <em>lebih dekat.</em></h2>
        </div>
        <div class="gallery-grid reveal">
            @foreach ([1 => 'Kolam renang di tepi pantai', 3 => 'Gedung hotel saat senja', 4 => 'Kolam renang dan kursi santai', 6 => 'Kolam renang di antara pohon palem'] as $number => $caption)
                <div class="frame frame--tall">
                    <img class="photo" src="/img/opt/view-{{ $number }}.jpg" alt="{{ $caption }}" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>
</section>
