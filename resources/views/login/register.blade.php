@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
    <div class="wrap--narrow head">
        <h1 class="title mb-4">Buat akun</h1>
        <form action="/register" method="post">
            @csrf
            <div class="group mb-3">
                @foreach ([
                    'name' => ['Nama lengkap', 'text', 'name'],
                    'username' => ['Username', 'text', 'username'],
                    'password' => ['Password', 'password', 'new-password'],
                    'password_confirmation' => ['Ulangi', 'password', 'new-password'],
                ] as $field => [$label, $type, $auto])
                    <div class="row-field">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}" required autocomplete="{{ $auto }}"
                            class="form-control @error($field) is-invalid @enderror"
                            @if ($type === 'text') value="{{ old($field) }}" @endif>
                        @error($field)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>
        <p class="mt-4">Sudah punya akun? <a href="/login">Masuk</a></p>
    </div>
@endsection
