@extends('layouts.app')

@section('title', ! empty($filters['place']) ? 'Penginapan di ' . $filters['place'] : 'Direktori penginapan')

@section('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
@endsection

@section('content')
    @include('art.banner', [
        'title' => ! empty($filters['place']) ? 'Penginapan di ' . ucwords($filters['place']) : 'Direktori penginapan',
        'sub' => number_format($total, 0, ',', '.') . ' hotel, resor, vila, homestay, dan lainnya dari Sabang sampai Merauke',
        'motif' => 'temple', 'colour' => '#8f2c07',
    ])

    <div class="wrap block">
        <form class="lodge-search" action="/penginapan" method="GET" role="search">
            <div class="group">
                <div class="row-field">
                    <label for="place">Daerah</label>
                    <input class="form-control" id="place" name="place" list="places" value="{{ $filters['place'] ?? '' }}" placeholder="Mis. Ubud, Toba, Raja Ampat" autocomplete="off">
                </div>
                <div class="row-field">
                    <label for="q">Nama</label>
                    <input class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Opsional">
                </div>
            </div>
            <datalist id="places">
                @foreach ($places as $name)
                    <option value="{{ $name }}">
                @endforeach
            </datalist>
            <button class="btn btn-primary" type="submit">Cari penginapan</button>
        </form>

        <p class="lodge-note"><i class="bi bi-info-circle" aria-hidden="true"></i> Info dari OpenStreetMap, tanpa harga dan belum bisa dipesan di sini. Hotel yang bisa dipesan ada di <a href="/hotels{{ ! empty($filters['place']) ? '?city=' . urlencode($filters['place']) : '' }}">Cari hotel</a>.</p>

        @if (! $total)
            <div class="card-flat">
                <h2 class="subtitle">Direktori belum dimuat</h2>
                <p class="muted mb-0">Data penginapan belum diimpor ke server ini.</p>
            </div>
        @else
            <nav class="chips" aria-label="Jenis penginapan">
                @php($query = Arr::except($filters, ['kind']))
                <a href="/penginapan?{{ http_build_query($query) }}" @if (empty($filters['kind'])) aria-current="true" @endif>Semua <span>{{ $kinds->sum() }}</span></a>
                @foreach (\App\Models\Lodging::KINDS as $kind => $label)
                    @if ($kinds[$kind] ?? 0)
                        <a href="/penginapan?{{ http_build_query($query + ['kind' => $kind]) }}" @if (($filters['kind'] ?? null) === $kind) aria-current="true" @endif>{{ $label }} <span>{{ $kinds[$kind] }}</span></a>
                    @endif
                @endforeach
            </nav>

            @if ($lodgings->isEmpty())
                <div class="card-flat">
                    <h2 class="subtitle">Belum ada yang tercatat</h2>
                    <p class="muted mb-0">Coba nama kota atau kabupaten lain, atau kosongkan nama.</p>
                </div>
            @else
                @php($points = $lodgings->getCollection()->map(fn ($l) => [round($l->lat, 5), round($l->lon, 5), $l->name, $l->kindLabel(), $l->mapUrl()])->values())
                <div class="lodge-map" id="lodge-map" data-points="{{ $points->toJson() }}" role="region" aria-label="Peta penginapan di halaman ini"></div>
                <div class="lodges">
                    @foreach ($lodgings as $lodging)
                        @include('lodgings.card')
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-4">{{ $lodgings->links('pagination::bootstrap-5') }}</div>
            @endif
        @endif

        <p class="muted small mt-4">Data direktori © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">kontributor OpenStreetMap</a>, lisensi ODbL.</p>
    </div>
@endsection
