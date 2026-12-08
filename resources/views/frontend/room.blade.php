@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Kamar {{ $room->no }}</title>
@endsection

@section('body-class', 'has-sticky-cta')

@section('content')
    <div class="modal fade" id="checkin" tabindex="-1" aria-labelledby="checkinLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="post" action="/order">
                @csrf
                <input type="hidden" name="customer" value="{{ $customer }}">
                <input type="hidden" name="room" value="{{ $room->id }}">
                <div class="modal-header">
                    <h2 class="modal-title h3" id="checkinLabel">Kapan menginap?</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="check_in" class="form-label">Check-in</label>
                        <input type="date" class="form-control" required id="check_in" name="from">
                    </div>
                    <div>
                        <label for="check_out" class="form-label">Check-out</label>
                        <input type="date" class="form-control" required id="check_out" name="to">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-line" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Cek tanggal</button>
                </div>
            </form>
        </div>
    </div>

    <div class="wrap page-head">
        <p class="eyebrow">Hingga {{ $room->capacity }} tamu</p>
        <h1 class="h-page mb-0">{{ $room->type->name }} <em>#{{ $room->no }}</em></h1>
    </div>

    <div class="wrap">
        <div class="split split--wide align-items-start">
            <div>
                @if ($room->images->count() > 1)
                    <div id="room-photos" class="carousel slide frame">
                        <div class="carousel-inner h-100">
                            @foreach ($room->images as $image)
                                <div class="carousel-item h-100 {{ $loop->first ? 'active' : '' }}">
                                    <img class="photo" src="{{ asset('storage/' . $image->image) }}"
                                        alt="Foto {{ $loop->iteration }} kamar {{ $room->no }}">
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#room-photos"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Foto sebelumnya</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#room-photos"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Foto berikutnya</span>
                        </button>
                    </div>
                @else
                    <div class="frame">
                        <img class="photo" src="{{ $room->photo_url }}" alt="Foto kamar {{ $room->no }}">
                    </div>
                @endif
            </div>

            <aside class="panel" aria-label="Harga dan pemesanan">
                <p class="price mb-3">Rp {{ number_format($room->price, 0, ',', '.') }} <small>/ malam</small></p>
                @php
                    $icons = ['kamar mandi' => 'droplet', 'ruang' => 'door-open', 'balkon' => 'sun', 'sofa' => 'lamp', 'wifi' => 'wifi', 'televisi' => 'tv', 'ac' => 'snow', 'pemanas' => 'thermometer-half'];
                @endphp
                <ul class="spec-grid">
                    @foreach (array_merge($room->layout_list, $room->amenity_list) as $item)
                        @php $icon = collect($icons)->first(fn ($value, $word) => preg_match('/\b' . $word . '/i', $item)) ?? 'check2-circle'; @endphp
                        <li><i class="bi bi-{{ $icon }}" aria-hidden="true"></i>{{ $item }}</li>
                    @endforeach
                </ul>

                @if ($request->from)
                    <dl class="summary mb-4">
                        <dt>Check-in</dt>
                        <dd>{{ \Carbon\Carbon::parse($request->from)->locale('id')->isoFormat('D MMMM Y') }}</dd>
                        <dt>Check-out</dt>
                        <dd>{{ \Carbon\Carbon::parse($request->to)->locale('id')->isoFormat('D MMMM Y') }}</dd>
                    </dl>
                    <form action="/order" method="POST" class="d-none d-lg-grid" id="book-now">
                        @csrf
                        <input type="hidden" name="customer" value="{{ $customer }}">
                        <input type="hidden" name="room" value="{{ $room->id }}">
                        <input type="hidden" name="from" value="{{ $request->from }}">
                        <input type="hidden" name="to" value="{{ $request->to }}">
                        <button type="submit" class="btn btn-primary">Pesan sekarang</button>
                    </form>
                @else
                    <button type="button" class="btn btn-primary w-100 d-none d-lg-inline-flex" data-bs-toggle="modal"
                        data-bs-target="#checkin">Pesan sekarang</button>
                @endif
            </aside>
        </div>
    </div>

    <div class="wrap section">
        <section class="policy">
            <h2 class="h3">Check-in</h2>
            <div>
                <p class="mb-1">Check-in mulai pukul 14.00.</p>
                <p class="mb-0">Check-out paling lambat pukul 12.00.</p>
            </div>
        </section>
        <section class="policy">
            <h2 class="h3">Kebijakan</h2>
            <div>
                <p>Dilarang merokok di ruang tidur. Tersedia ruangan khusus merokok.</p>
                <p class="mb-0">Check-out melewati jam yang ditentukan dikenakan biaya Rp 100.000 per jam.</p>
            </div>
        </section>
        <section class="policy">
            <h2 class="h3">Fasilitas</h2>
            <div>
                <p>Sarapan dan makan siang gratis dengan pilihan beberapa menu.</p>
                <p class="mb-0">Wifi gratis berkecepatan tinggi dan kolam renang untuk semua umur.</p>
            </div>
        </section>
        <section class="policy">
            <h2 class="h3">Lokasi</h2>
            <div class="frame">
                <iframe class="w-100 h-100 border-0" title="Peta lokasi"
                    src="{{ config('hotel.map_embed') }}"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </section>
    </div>

    <div class="sticky-cta">
        <p class="price">Rp {{ number_format($room->price, 0, ',', '.') }} <small>/ malam</small></p>
        @if ($request->from)
            <button type="submit" form="book-now" class="btn btn-gold">Pesan</button>
        @else
            <button type="button" class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#checkin">Pesan</button>
        @endif
    </div>
@endsection

@section('script')
    <script>
        // Move keyboard focus to the first date field when the modal opens.
        document.getElementById('checkin')?.addEventListener('shown.bs.modal', function () {
            document.getElementById('check_in').focus();
        });
    </script>
@endsection
