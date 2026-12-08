@forelse ($hotels as $hotel)
    @include('hotels.card', ['hotel' => $hotel, 'stayQuery' => $stayQuery])
@empty
    <p class="muted">Belum ada pilihan untuk {{ $city }}. <a href="/hotels">Cari sendiri</a>.</p>
@endforelse
