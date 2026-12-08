@extends('frontend.inc.main')

@section('title')
    <title>Booking-Aj | Akun saya</title>
@endsection

@section('content')
    @php
        $isExternal = $user->image && \Illuminate\Support\Str::startsWith($user->image, ['http://', 'https://']);
        $avatar = $user->image == null ? '/img/default-user.jpg' : ($isExternal ? $user->image : asset('storage/' . $user->image));
        $customer = $user->Customer;
    @endphp

    <div class="wrap page-head">
        <p class="eyebrow">Akun saya</p>
        <h1 class="h-page mb-0">{{ $customer->name }}</h1>
    </div>

    <div class="wrap pb-5 account">
        <aside class="profile-head text-center">
            <img src="{{ $avatar }}" alt="Foto profil" class="avatar mb-3">
            <p class="mb-1">{{ $customer->job ?? '-' }}</p>
            <p class="lead-muted mx-auto">{{ $customer->address ?? '-' }}</p>
            <a href="/myaccount/edit" class="btn btn-line">{{ $user->image == null ? 'Tambah foto' : 'Ubah foto' }}</a>
        </aside>

        <div class="d-grid gap-4">
            @foreach (['success' => 'success', 'error' => 'danger'] as $key => $style)
                @if (session($key))
                    <div class="alert alert-{{ $style }} alert-dismissible mb-0" role="alert">
                        {{ session($key) }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
            @endforeach

            <form action="/myaccount/{{ $user->id }}/update" method="post" autocomplete="off" class="ios-section">
                @csrf
                <h2 class="h3 mb-3">Data diri</h2>
                <div class="ios-group">
                    @foreach ([
                        ['name', 'Nama', 'text', $customer->name, true],
                        ['username', 'Username', 'text', $user->username, true],
                        ['email', 'Email', 'email', $user->email, true],
                        ['nik', 'NIK', 'text', $customer->nik, true],
                        ['telp', 'Telepon', 'text', $user->telp, true],
                        ['birthdate', 'Tanggal lahir', 'date', $customer->birthdate, false],
                        ['address', 'Alamat', 'text', $customer->address, false],
                        ['job', 'Pekerjaan', 'text', $customer->job, false],
                        ['card_number', 'Nomor kartu', 'text', $user->card_number, false],
                    ] as [$field, $label, $type, $value, $required])
                        <div class="ios-row">
                            <label class="form-label" for="{{ $field }}">{{ $label }}{{ $required ? ' *' : '' }}</label>
                            <input type="{{ $type }}" class="form-control @error($field) is-invalid @enderror"
                                name="{{ $field }}" id="{{ $field }}" value="{{ old($field, $value) }}"
                                @required($required)>
                            @error($field)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                    <fieldset class="ios-row">
                        <legend class="form-label float-start w-auto">Jenis kelamin</legend>
                        @foreach (['L' => 'Pria', 'P' => 'Wanita'] as $value => $label)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jk" value="{{ $value }}"
                                    id="jk{{ $value }}" @checked($customer->jk == $value)>
                                <label class="form-check-label" for="jk{{ $value }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </fieldset>
                </div>
                <button type="submit" class="btn btn-primary mt-4">Simpan</button>
            </form>

            <form action="/myaccount/{{ $user->id }}/update" method="post" class="ios-section">
                @csrf
                <h2 class="h3 mb-3">Ganti password</h2>
                <div class="ios-group">
                    <div class="ios-row">
                        <label class="form-label" for="newpassword">Password baru</label>
                        <input type="password" class="form-control" name="newpassword" id="newpassword" required>
                    </div>
                    <div class="ios-row">
                        <label class="form-label" for="confirmation">Ulangi password</label>
                        <input type="password" class="form-control" name="confirmation" id="confirmation" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-line mt-4">Ganti password</button>
            </form>
        </div>
    </div>
@endsection
