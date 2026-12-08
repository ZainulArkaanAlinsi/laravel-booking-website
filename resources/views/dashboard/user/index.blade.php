@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    <div class="wrap head">
        <h1 class="title mb-3">Pengguna</h1>
        <div class="d-flex flex-wrap justify-content-between gap-2">
            <nav class="segmented" aria-label="Menu admin">
                <a href="/dashboard">Pesanan</a>
                <a href="/dashboard/user" aria-current="page">Pengguna</a>
            </nav>
            <a class="btn btn-primary btn-sm" href="/dashboard/user/create">Tambah pengguna</a>
        </div>
    </div>

    <div class="wrap block">
        <div class="table-card">
            <table class="table align-middle">
                <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th></th></tr></thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->Customer->name ?? '-' }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email ?? '-' }}</td>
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
