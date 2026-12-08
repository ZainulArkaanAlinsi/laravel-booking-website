@php
    $keep = request()->only('city', 'from', 'to', 'adults');
    $sort = $filters['sort'] ?? 'price';
    $active = count(array_filter(\Illuminate\Support\Arr::only($filters, ['q', 'stars', 'max_price'])));
@endphp
<div class="result-tools">
    <nav class="segmented" aria-label="Urutkan">
        @foreach (['price' => 'Termurah', 'rating' => 'Rating', 'price_desc' => 'Termahal'] as $value => $label)
            <a href="/hotels?{{ http_build_query(array_filter(['sort' => $value] + $filters) + $keep) }}"
                @if ($sort === $value) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <button type="button" class="btn btn-line btn-sm" data-bs-toggle="modal" data-bs-target="#filter-sheet">
        <i class="bi bi-sliders" aria-hidden="true"></i> Saring{{ $active ? ' (' . $active . ')' : '' }}
    </button>
</div>

<div class="modal fade" id="filter-sheet" tabindex="-1" aria-labelledby="filter-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="/hotels" method="GET">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="filter-title">Saring hotel</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @foreach ($keep + ['sort' => $sort] as $name => $value)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endforeach
                <div class="ios-group mb-3">
                    <div class="ios-row">
                        <label class="form-label" for="q">Nama hotel</label>
                        <input type="search" class="form-control" name="q" id="q" maxlength="80" value="{{ $filters['q'] ?? '' }}">
                    </div>
                    <div class="ios-row">
                        <label class="form-label" for="max_price">Harga maks</label>
                        <input type="number" class="form-control" name="max_price" id="max_price" min="0" step="50000"
                            inputmode="numeric" placeholder="Rp" value="{{ $filters['max_price'] ?? '' }}">
                    </div>
                </div>
                <fieldset>
                    <legend class="form-label">Bintang minimal</legend>
                    <div class="segmented segmented--radio">
                        @foreach (['' => 'Semua', 2 => '2★', 3 => '3★', 4 => '4★', 5 => '5★'] as $value => $label)
                            <input type="radio" class="visually-hidden" name="stars" id="stars-{{ $value ?: 'all' }}"
                                value="{{ $value }}" @checked((string) ($filters['stars'] ?? '') === (string) $value)>
                            <label for="stars-{{ $value ?: 'all' }}">{{ $label }}</label>
                        @endforeach
                    </div>
                </fieldset>
            </div>
            <div class="modal-footer">
                <a class="btn btn-line" href="/hotels?{{ http_build_query($keep) }}">Hapus saringan</a>
                <button type="submit" class="btn btn-primary">Terapkan</button>
            </div>
        </form>
    </div>
</div>
