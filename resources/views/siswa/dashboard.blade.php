@extends('layouts.app')
@section('judul', 'Dasbor Siswa')

@section('konten')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Dasbor</h4>
    <p class="text-muted">
        Selamat datang, {{ auth('siswa')->user()->nama }}. Dashboard bersama ini menampilkan laporan dari seluruh siswa, termasuk laporan siswa lain. Laporan anonim tetap disembunyikan identitas pelapor.
    </p>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1">Total Laporan</p>
                        <h3 class="fw-bold mb-0">{{ $totalLaporan }}</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1">Dalam Tinjauan</p>
                        <h3 class="fw-bold mb-0">{{ $dalamTinjauan }}</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                        <i class="bi bi-clock"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1">Kasus Selesai</p>
                        <h3 class="fw-bold mb-0">{{ $selesai }}</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1">Laporan Saya</p>
                        <h3 class="fw-bold mb-0">{{ $totalLaporanSaya }}</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                        <i class="bi bi-person-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Aktivitas Laporan Bersama</span>
                <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-primary">Laporan Saya</a>
            </div>
            <div class="card-body p-0">
                @if($semuaLaporan->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada laporan</p>
                        <a href="{{ route('laporan.create') }}" class="btn btn-primary btn-sm">Buat Laporan Pertama</a>
                    </div>
                @else
                    <div class="list-group list-group-flush rounded-bottom">
                        @foreach($semuaLaporan as $laporan)
                            @php
                                $milikSaya = $laporan->dibuat_oleh_siswa_id === auth('siswa')->id() || $laporan->siswa_id === auth('siswa')->id();
                            @endphp
                            <div class="list-group-item px-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0">
                                        <i class="bi bi-file-earmark-text"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="fw-semibold text-truncate">{{ $laporan->judul }}</div>
                                        <div class="text-muted small">
                                            Pelapor: {{ $laporan->mode === 'anonim' ? 'Anonim' : ($laporan->pelapor?->nama ?? 'Tidak diketahui') }} · ID Laporan: {{ $laporan->id }} · {{ $laporan->created_at->format('d M Y') }}
                                        </div>
                                        <div class="text-muted small">
                                            Korban:
                                            @if($laporan->mode === 'anonim')
                                                Anonim
                                            @elseif(($laporan->jenis_korban ?? null) === 'diri-sendiri')
                                                {{ $laporan->pelapor?->nama ?? ($laporan->nama_korban ?? '-') }}
                                            @else
                                                {{ $laporan->nama_korban ?? '-' }}
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ route('laporan.lacak', $laporan->id) }}" class="btn btn-sm btn-outline-primary">
                                        {{ $milikSaya ? 'Lacak' : 'Lihat Detail' }}
                                    </a>
                                    <span class="badge bg-{{ $laporan->warna_badge }} rounded-pill px-3 py-2">
                                        {{ $laporan->label_status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Tindakan Cepat</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('laporan.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Buat Laporan
                </a>
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-person-lines-fill me-2"></i>Laporan Saya
                </a>
    
            </div>
        </div>

        <div class="card">
            <div class="card-header">Laporan Saya</div>
            <div class="card-body">
                @if($laporanSaya->isNotEmpty())
                    <p class="text-muted mb-3">
                        Anda sudah membuat {{ $totalLaporanSaya }} laporan. Histori dan pesan kasus ada di halaman ini.
                    </p>
                    @foreach($laporanSaya->take(3) as $laporan)
                        <a href="{{ route('laporan.lacak', $laporan) }}" class="d-block text-decoration-none border-bottom pb-2 mb-2">
                            <div class="fw-semibold text-dark">{{ $laporan->judul }}</div>
                            <div class="text-muted">ID Laporan: {{ $laporan->id }} - {{ $laporan->label_status }}</div>
                        </a>
                    @endforeach
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary btn-sm w-100 mt-2">Buka Laporan Saya</a>
                @else
                    <p class="text-muted text-center mb-0">Belum ada laporan yang Anda buat</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
