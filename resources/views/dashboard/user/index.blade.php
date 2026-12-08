@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    @include('art.banner', ['title' => 'Pengguna', 'sub' => $users->total() . ' akun tamu', 'motif' => 'city', 'colour' => '#1f2a44'])
    <div class="wrap pt-3 pb-2">
        <div class="d-flex flex-wrap justify-content-between gap-2">
            <nav class="segmented" aria-label="Menu admin">
                <a href="/dashboard">Pesanan</a>
                <a href="/dashboard/user" aria-current="page">Pengguna</a>
            </nav>
            <a class="btn btn-primary btn-sm" href="/dashboard/user/create">Tambah pengguna</a>
        </div>
    </div>

    <div class="wrap block">
        <div class="table-card table-card--stack">
            <table class="table align-middle">
                <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th></th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td data-label="Nama"><span class="initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->Customer->name ?? $user->username, 0, 1)) }}</span>{{ $user->Customer->name ?? '-' }}</td>
                            <td data-label="Username">{{ $user->username }}</td>
                            <td data-label="Email">{{ $user->email ?? '-' }}</td>
                            <td class="text-end">
                                <a class="btn btn-line btn-sm" href="/dashboard/user/{{ $user->username }}/edit">Ubah</a>
                                <form action="/dashboard/user/{{ $user->id }}/delete" method="POST" class="d-inline"
                                    data-confirm="Hapus pengguna ini beserta riwayat pesanannya?">
                                    @csrf
                                    <button type="submit" class="btn btn-link btn-sm text-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="muted">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
    </div>
@endsection
