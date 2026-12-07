@include('vendor.sweetalert.alert')
@php
    $flash = collect([
        'loginError' => ['error', 'Gagal'],
        'success' => ['success', 'Berhasil'],
        'asking' => ['info', 'Info'],
    ])->first(fn ($meta, $key) => session()->has($key));
    $message = session('loginError') ?? session('success') ?? session('asking');
@endphp
@if ($flash)
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: @json($flash[0]),
            title: @json($flash[1]),
            text: @json($message),
            confirmButtonColor: '#14291f',
        });
    </script>
@endif
