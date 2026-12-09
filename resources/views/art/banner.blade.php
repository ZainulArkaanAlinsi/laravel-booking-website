{{-- Coloured page header with a drawn scene. $title, optional $sub, $motif, $colour --}}
<header class="banner motif" style="--c: {{ $colour ?? '#c2410c' }}">
    @include('art.scene', ['motif' => $motif ?? 'mountain'])
    <div class="{{ $width ?? 'wrap' }} banner__body">
        <h1>{{ $title }}</h1>
        @isset($sub)
            <p>{{ $sub }}</p>
        @endisset
    </div>
</header>
