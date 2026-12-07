@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Foto profil</title>
@endsection

@section('content')
    <div class="wrap page-head">
        <p class="eyebrow">{{ $user->Customer->name }}</p>
        <h1 class="h-page mb-0">{{ $user->image == null ? 'Tambah' : 'Ubah' }} <em>foto profil.</em></h1>
    </div>

    <form id="delete-photo" action="/myaccount/{{ $user->id }}/delete-foto" method="post">@csrf</form>

    <div class="wrap pb-5 account">
        <aside class="panel text-center">
            <img src="{{ $user->image == null ? '/img/default-user.jpg' : asset('storage/' . $user->image) }}"
                alt="Foto profil saat ini" class="avatar mb-3">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="/myaccount" class="btn btn-line">Kembali</a>
                @if ($user->image != null)
                    <button type="submit" form="delete-photo" class="btn btn-outline-danger">Hapus foto</button>
                @endif
            </div>
        </aside>

        <form action="/myaccount/addimage" method="post" enctype="multipart/form-data" class="panel align-self-start">
            @csrf
            <input type="hidden" name="id" value="{{ $user->id }}">
            <label for="bukti" class="form-label">Pilih gambar</label>
            <input type="file" class="form-control @error('image') is-invalid @enderror" required name="image"
                id="bukti" accept="image/*">
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <button class="btn btn-primary mt-4" type="submit">Unggah</button>
        </form>
    </div>
@endsection
