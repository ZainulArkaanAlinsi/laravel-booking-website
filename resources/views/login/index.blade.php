@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    @include('art.banner', ['title' => 'Masuk', 'sub' => 'Lanjutkan cari kamar', 'motif' => 'temple', 'colour' => '#c2410c', 'width' => 'wrap--narrow'])
    <div class="wrap--narrow head">
        <form action="/login" method="post">
            @csrf
            <div class="group mb-3">
                <div class="row-field">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required autofocus autocomplete="username">
                </div>
                <div class="row-field">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required autocomplete="current-password">
                </div>
            </div>
            <div class="switch mb-4">
                <input type="checkbox" role="switch" id="remember" name="remember" value="1">
                <label for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="mt-4">Belum punya akun? <a href="/register">Daftar</a></p>
    </div>
@endsection
