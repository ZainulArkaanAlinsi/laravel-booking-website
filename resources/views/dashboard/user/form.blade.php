@extends('layouts.app')

@section('title', $user ? 'Ubah pengguna' : 'Tambah pengguna')

@section('content')
    <div class="wrap--narrow head">
        <h1 class="title">{{ $user ? 'Ubah pengguna' : 'Tambah pengguna' }}</h1>
    </div>
    <div class="wrap--narrow block">
        <form action="/dashboard/user/{{ $user ? 'update' : 'post' }}" method="POST" autocomplete="off">
            @csrf
            @if ($user)
                <input type="hidden" name="id" value="{{ $user->id }}">
            @endif
            <div class="group mb-3">
                @foreach (array_filter([
                    ['name', 'Nama', 'text', $user?->Customer?->name],
                    ['username', 'Username', 'text', $user?->username],
                    ['email', 'Email', 'email', $user?->email],
                    ['telp', 'Telepon', 'tel', $user?->telp],
                    $user ? null : ['password', 'Password', 'password', null],
                ]) as [$field, $label, $type, $value])
                    <div class="row-field">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}"
                            class="form-control @error($field) is-invalid @enderror"
                            @if ($type !== 'password') value="{{ old($field, $value) }}" @endif
                            @required(in_array($field, ['name', 'username', 'password']))>
                        @error($field)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>
            <a class="btn btn-line" href="/dashboard/user">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
@endsection
