<!DOCTYPE html>
<html lang="id">

<head>
    <title>Booking-Aj | Masuk</title>
    @include('frontend.inc.links')
</head>

<body>
    <main class="auth">
        <div class="auth__photo">
            <img class="photo" src="/img/opt/view-3.jpg" alt="">
        </div>
        <div class="auth__form">
            <a class="brand brand--dark" href="/">Booking-Aj</a>
            <h1 class="h-section mt-4">Selamat datang <em>kembali.</em></h1>

            <form action="/login" method="post" autocomplete="off" class="mt-4">
                @csrf
                <div class="ios-group mb-3">
                <div class="ios-row">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required autofocus
                        value="{{ Cookie::get('username') ?? '' }}">
                </div>
                <div class="ios-row">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                </div>
                <div class="form-check form-switch mb-4">
                    <input type="checkbox" class="form-check-input" role="switch" id="remember" name="remember" value="1"
                        @checked(Cookie::has('username'))>
                    <label for="remember" class="form-check-label">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            </form>

            <p class="mt-4 mb-0">Belum punya akun? <a href="/register">Daftar</a></p>
        </div>
    </main>

    @include('login.alerts')
</body>

</html>
