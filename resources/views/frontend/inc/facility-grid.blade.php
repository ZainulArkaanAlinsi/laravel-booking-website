<ul class="bento">
    @foreach (config('hotel.facilities') as $facility)
        @php $plain = in_array($loop->iteration, [2, 4], true); @endphp
        <li class="bento__tile {{ $plain ? 'bento__tile--plain' : '' }} reveal">
            @unless ($plain)
                <img src="/frontend/img/fasilitas/{{ $facility['img'] }}" alt="" loading="lazy">
            @endunless
            <i class="bi bi-{{ $facility['icon'] }}" aria-hidden="true"></i>
            <div>
                <h3>{{ $facility['name'] }}</h3>
                <p>{{ $facility['text'] }}</p>
            </div>
        </li>
    @endforeach
</ul>
