@extends('layouts.app')

@section('title', 'Disimpan')

@section('content')
    <div class="wrap head">
        <h1 class="title mb-1">Disimpan</h1>
        <p class="muted mb-0">Hotel yang kamu tandai dengan hati. Tersimpan di browser ini saja.</p>
    </div>

    <div class="wrap block">
        <div class="results" id="saved-list"></div>
        <div class="empty-state" id="saved-empty" hidden>
            <i class="bi bi-heart" aria-hidden="true"></i>
            <h2 class="subtitle">Belum ada yang disimpan</h2>
            <p class="muted">Tekan ikon hati di kartu hotel untuk menyimpannya di sini.</p>
            <a class="btn btn-primary" href="/hotels">Cari hotel</a>
        </div>
    </div>
@endsection
