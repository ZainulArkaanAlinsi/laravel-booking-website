@extends('layouts.app')

@section('title', 'Akun saya')

@section('content')
    <div class="cover">@include('art.scene', ['motif' => 'mountain'])</div>
    <div class="wrap--narrow identity text-center">
        @include('user.avatar', ['user' => $user])
        <h1 class="subtitle mt-3 mb-1">{{ $user->Customer->name }}</h1>
        <a href="/myaccount/edit" class="small">{{ $user->image ? 'Ubah foto' : 'Tambah foto' }}</a>
    </div>

    <div class="wrap--narrow block d-grid gap-4">
        <nav class="menu" aria-label="Menu akun">
            @foreach ([['/history', 'ticket-perforated', '#c2410c', 'Pesanan saya'], ['/hotels', 'search', '#0284c7', 'Cari hotel'], ['/myaccount/edit', 'camera', '#7c3aed', 'Foto profil'], ['/about', 'info-circle', '#16a34a', 'Tentang aplikasi']] as [$url, $icon, $colour, $label])
                <a href="{{ $url }}"><span style="--c: {{ $colour }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>{{ $label }}<i class="bi bi-chevron-right" aria-hidden="true"></i></a>
            @endforeach
        </nav>
        <form action="/myaccount/{{ $user->id }}/update" method="post">
            @csrf
            <h2 class="subtitle">Data diri</h2>
            <div class="group">
                @foreach ([
                    ['name', 'Nama', 'text', $user->Customer->name, true],
                    ['username', 'Username', 'text', $user->username, true],
                    ['email', 'Email', 'email', $user->email, false],
                    ['telp', 'Telepon', 'tel', $user->telp, false],
                ] as [$field, $label, $type, $value, $required])
                    <div class="row-field">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <input type="{{ $type }}" class="form-control @error($field) is-invalid @enderror"
                            name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $value) }}" @required($required)>
                        @error($field)
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-primary mt-3">Simpan</button>
        </form>

        <form action="/myaccount/{{ $user->id }}/update" method="post">
            @csrf
            <h2 class="subtitle">Ganti password</h2>
            <div class="group">
                <div class="row-field">
                    <label for="newpassword">Baru</label>
                    <input type="password" class="form-control @error('newpassword') is-invalid @enderror" name="newpassword" id="newpassword" required minlength="8" autocomplete="new-password">
                    @error('newpassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="row-field">
                    <label for="confirmation">Ulangi</label>
                    <input type="password" class="form-control" name="confirmation" id="confirmation" required autocomplete="new-password">
                </div>
            </div>
            <button type="submit" class="btn btn-line mt-3">Ganti password</button>
        </form>
    </div>
@endsection
