@extends('layouts.app')
@section('judul', 'Notifikasi')

@section('konten')
@php
    $modeBk = $modeBk ?? false;
@endphp

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">Notifikasi</h4>
        <p class="text-muted">
            {{ $belumDibaca }} belum dibaca
        </p>
    </div>
    @if($belumDibaca > 0)
    <form action="{{ route($modeBk ? 'bk.notifikasi.baca.semua' : 'notifikasi.baca.semua') }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-check-all me-1"></i>Tandai Semua Dibaca
        </button>
    </form>
    @endif
</div>

<div class="d-flex flex-column gap-3">
    @forelse($notifikasi as $notif)
    @php
        $iconMap = [
            'pembaruan' => ['bi-arrow-clockwise', '#EFF6FF', '#2563EB'],
            'pesan' => ['bi-chat-dots', '#F0FDFA', '#14B8A6'],
            'status' => ['bi-check-circle', '#ECFDF5', '#059669'],
            'pengumuman' => ['bi-megaphone', '#FFFBEB', '#D97706'],
            'komunitas' => ['bi-people', '#EFF6FF', '#2563EB'],
        ];
        $icon = $iconMap[$notif->tipe] ?? ['bi-bell', '#F3F4F6', '#6B7280'];
    @endphp
    <div class="card {{ is_null($notif->dibaca_pada) ? 'border-primary border-opacity-25' : '' }}">
        <div class="card-body d-flex align-items-start gap-3 py-3">
            <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0">
                <i class="bi {{ $icon[0] }}"></i>
            </div>

            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                    <p class="fw-semibold mb-1 {{ is_null($notif->dibaca_pada) ? 'text-dark' : 'text-secondary' }}">
                        {{ $notif->judul }}
                        @if($notif->jumlah > 1)
                            <span class="badge bg-secondary rounded-pill ms-2">{{ $notif->jumlah }}</span>
                        @endif
                    </p>
                    <span class="text-muted">
                        {{ $notif->created_at->diffForHumans() }}
                    </span>
                </div>
                <p class="text-muted mb-0">{{ $notif->isi }}</p>
            </div>

            @if(is_null($notif->dibaca_pada))
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <div class="rounded-circle bg-primary"></div>
                <form action="{{ route($modeBk ? 'bk.notifikasi.baca' : 'notifikasi.baca', $notif->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                        Tandai Dibaca
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <i class="bi bi-bell-slash fs-1 text-muted d-block mb-3"></i>
        <h6 class="fw-semibold text-muted">Belum ada notifikasi</h6>
        <p class="text-muted">
            Notifikasi akan muncul saat ada pembaruan kasus atau pesan baru.
        </p>
    </div>
    @endforelse
</div>
@endsection
