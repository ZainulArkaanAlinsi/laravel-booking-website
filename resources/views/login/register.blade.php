<!DOCTYPE html>
<html lang="id">

<head>
    <title>Booking-Aj | Daftar</title>
    @include('frontend.inc.links')
</head>

<body>
    <main class="auth">
        <div class="auth__photo">
            <img class="photo" src="/img/opt/view-6.jpg" alt="">
        </div>
        <div class="auth__form">
            <a class="brand brand--dark" href="/">Booking-Aj</a>
            <h1 class="h-section mt-4">Buat <em>akun.</em></h1>

            <form action="/register" method="post" class="mt-4">
                @csrf
                <div class="ios-group mb-3">
                @foreach ([
                    'name' => ['Nama lengkap', 'text'],
                    'username' => ['Username', 'text'],
                    'password' => ['Password', 'password'],
                    'password_confirmation' => ['Ulangi password', 'password'],
                ] as $field => [$label, $type])
                    <div class="ios-row">
                        <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}" required
                            class="form-control @error($field) is-invalid @enderror"
                            @if ($type === 'text') value="{{ old($field) }}" @endif>
                        @error($field)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-2">Daftar</button>
            </form>

            <p class="mt-4 mb-0">Sudah punya akun? <a href="/login">Masuk</a></p>
        </div>
    </main>

    @include('login.alerts')
</body>

</html>
