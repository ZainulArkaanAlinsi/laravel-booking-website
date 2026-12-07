@php
    $facilities = [
        ['img' => 1, 'name' => 'Kolam renang', 'text' => 'Luas, bersih, dengan kedalaman untuk semua umur.'],
        ['img' => 2, 'name' => 'Wifi gratis', 'text' => 'Koneksi berkecepatan tinggi.'],
        ['img' => 3, 'name' => 'Sarapan', 'text' => 'Gratis, dengan pilihan beberapa menu.'],
        ['img' => 4, 'name' => 'Air hangat', 'text' => 'Tersedia untuk tamu.'],
        ['img' => 5, 'name' => 'Makan siang', 'text' => 'Gratis, dengan pilihan beberapa menu.'],
    ];
@endphp
<section class="section section--forest" aria-labelledby="facility-title">
    <div class="wrap">
        <div class="mb-5 reveal">
            <p class="eyebrow">Fasilitas</p>
            <h2 class="h-section" id="facility-title">Yang menemani<br><em>selama menginap.</em></h2>
        </div>
        <div class="gallery-grid">
            @foreach ($facilities as $facility)
                <figure class="m-0 reveal">
                    <div class="frame frame--tall mb-3">
                        <img class="photo" src="/frontend/img/fasilitas/{{ $facility['img'] }}.jpg" alt=""
                            loading="lazy">
                    </div>
                    <figcaption>
                        <h3 class="h4 mb-1">{{ $facility['name'] }}</h3>
                        <p class="lead-muted small mb-0">{{ $facility['text'] }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
