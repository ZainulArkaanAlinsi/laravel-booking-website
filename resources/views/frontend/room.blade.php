@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Kamar {{ $room->no }}</title>
@endsection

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
                <ul class="meta-list mb-4">
                    @foreach (array_merge($room->layout_list, $room->amenity_list) as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                @if ($request->from)
                    <dl class="summary mb-4">
                        <dt>Check-in</dt>
                        <dd>{{ \Carbon\Carbon::parse($request->from)->locale('id')->isoFormat('D MMMM Y') }}</dd>
                        <dt>Check-out</dt>
                        <dd>{{ \Carbon\Carbon::parse($request->to)->locale('id')->isoFormat('D MMMM Y') }}</dd>
                    </dl>
                    <form action="/order" method="POST" class="d-grid">
                        @csrf
                        <input type="hidden" name="customer" value="{{ $customer }}">
                        <input type="hidden" name="room" value="{{ $room->id }}">
                        <input type="hidden" name="from" value="{{ $request->from }}">
                        <input type="hidden" name="to" value="{{ $request->to }}">
                        <button type="submit" class="btn btn-primary">Pesan sekarang</button>
                    </form>
                @else
                    <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal"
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
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.9060098636683!2d106.96529953804958!3d-6.406108795364871!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6995d20156e367%3A0x5b7cd089c3c57813!2sSMK%20Bina%20Mandiri%20Multimedia%20Cileungsi!5e0!3m2!1sid!2sid!4v1675517872782!5m2!1sid!2sid"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
        </section>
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
