@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Cari kamar</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <p class="eyebrow">Kamar</p>
        <h1 class="h-page">Cari kamar <em>Anda.</em></h1>
        <p class="lead-muted" role="status">{{ $roomsCount }} kamar tersedia.</p>

        <form action="/rooms" method="GET" class="booking-bar border">
            <div>
                <label class="form-label" for="from">Check-in</label>
                <input type="date" name="from" id="from" class="form-control" value="{{ $request->from }}" required>
            </div>
            <div>
                <label class="form-label" for="to">Check-out</label>
                <input type="date" name="to" id="to" class="form-control" value="{{ $request->to }}" required>
            </div>
            <div>
                <label class="form-label" for="count">Jumlah tamu</label>
                <input type="number" name="count" id="count" class="form-control" value="{{ $request->count ?? 1 }}"
                    min="1" required>
            </div>
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>
    </div>

    <div class="wrap pb-5">
        <div class="result-list">
            @forelse ($rooms as $r)
                <article class="room-tile">
                    <div class="frame">
                        <img class="photo" src="{{ $r->photo_url }}" alt="Kamar {{ $r->no }}" loading="lazy">
                    </div>
                    <div class="room-tile__body">
                        <p class="eyebrow mb-0">Hingga {{ $r->capacity }} tamu</p>
                        <h2 class="h-card mb-0">{{ $r->type->name }} #{{ $r->no }}</h2>
                        <ul class="meta-list">
                            @foreach (array_merge($r->layout_list, $r->amenity_list) as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                        <p class="price">Rp {{ number_format($r->price, 0, ',', '.') }} <small>/ malam</small></p>

                        <div class="room-tile__actions">
                            @if ($request->from)
                                <form action="/order" method="post">
                                    @csrf
                                    <input type="hidden" name="room" value="{{ $r->id }}">
                                    <input type="hidden" name="from" value="{{ $request->from }}">
                                    <input type="hidden" name="to" value="{{ $request->to }}">
                                    <button class="btn btn-primary">Pesan</button>
                                </form>
                                <form action="/rooms/{{ $r->no }}" method="post">
                                    @csrf
                                    <input type="hidden" name="no" value="{{ $r->no }}">
                                    <input type="hidden" name="from" value="{{ $request->from }}">
                                    <input type="hidden" name="to" value="{{ $request->to }}">
                                    <button class="btn btn-line">Detail</button>
                                </form>
                            @else
                                <a href="/rooms/{{ $r->no }}" class="btn btn-primary">Pesan</a>
                                <a href="/rooms/{{ $r->no }}" class="btn btn-line">Detail</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="panel">
                    <h2 class="h-card">Belum ada kamar yang cocok</h2>
                    <p class="lead-muted">Ubah tanggal atau jumlah tamu, lalu cari lagi.</p>
                    <a class="btn btn-line" href="/rooms">Lihat semua kamar</a>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-5">
            {{ $rooms->appends($request->only('from', 'to', 'count'))->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
