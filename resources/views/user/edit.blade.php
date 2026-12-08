@extends('layouts.app')

@section('title', 'Foto profil')

@section('content')
    <div class="cover">@include('art.scene', ['motif' => 'mountain'])</div>
    <div class="wrap--narrow identity text-center">
        @include('user.avatar', ['user' => $user])
        <h1 class="subtitle mt-3">Foto profil</h1>
    </div>
    <div class="wrap--narrow block">
        <form action="/myaccount/addimage" method="post" enctype="multipart/form-data" class="card-flat">
            @csrf
            <input type="hidden" name="id" value="{{ $user->id }}">
            <label for="image" class="form-label">Pilih gambar (maks 5 MB)</label>
            <input type="file" class="form-control @error('image') is-invalid @enderror" required name="image" id="image" accept="image/*">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <button class="btn btn-primary mt-3" type="submit">Unggah</button>
        </form>
        <div class="d-flex gap-2 mt-3">
            <a href="/myaccount" class="btn btn-line">Kembali</a>
            @if ($user->image)
                <form action="/myaccount/{{ $user->id }}/delete-foto" method="post" data-confirm="Hapus foto profil?">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Hapus foto</button>
                </form>
            @endif
        </div>
    </div>
@endsection
