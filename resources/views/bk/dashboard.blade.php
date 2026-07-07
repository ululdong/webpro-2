@extends('layouts.app')
@section('judul', ($isAdmin ?? false) ? 'Dasbor Admin BK' : 'Dasbor BK')

@section('konten')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">{{ ($isAdmin ?? false) ? 'Dasbor Admin BK' : 'Dasbor Konselor BK' }}</h4>
        <p class="text-muted mb-0">
            {{ auth('bk')->user()->nama }} · {{ now()->isoFormat('dddd, D MMMM Y') }}
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @if($isAdmin ?? false)
            <a href="{{ route('bk.konselor.create') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-person-plus me-2"></i>Tambah Akun BK
            </a>
        @endif
        <a href="{{ route('bk.laporan') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-file-earmark-text me-2"></i>Lihat Semua Laporan
        </a>
    </div>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mb-4">
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fs-sm">{{ ($isAdmin ?? false) ? 'Menunggu Penugasan' : 'Kasus Ditugaskan' }}</p>
                        <h3 class="fw-bold mb-0">{{ $totalDitugaskan }}</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fs-sm">Prioritas Tinggi</p>
                        <h3 class="fw-bold mb-0">{{ $prioritasTinggi }}</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fs-sm">{{ ($isAdmin ?? false) ? 'Sudah Ditugaskan' : 'Selesai Bulan Ini' }}</p>
                        <h3 class="fw-bold mb-0">{{ $selesaiBulanIni }}</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 fs-sm">Pesan Belum Dibaca</p>
                        <h3 class="fw-bold mb-0">0</h3>
                    </div>
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:44px; height:44px;">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <div>
            <h6 class="mb-1">{{ ($isAdmin ?? false) ? 'Kasus Menunggu Penugasan' : 'Kasus yang Ditugaskan' }}</h6>
            <p class="text-muted mb-0">{{ ($isAdmin ?? false) ? 'Tentukan konselor untuk laporan berikut.' : 'Lihat kasus yang saat ini ditugaskan kepada Anda.' }}</p>
        </div>
        <a href="{{ route('bk.laporan') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        @if($kasusDitugaskan->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-3">{{ ($isAdmin ?? false) ? 'Tidak ada kasus yang menunggu penugasan.' : 'Belum ada kasus yang ditugaskan.' }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">ID Laporan</th>
                            <th>Judul</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kasusDitugaskan as $kasus)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="fw-semibold text-dark">{{ $kasus->id }}</span>
                                @if(!empty($unread[$kasus->id] ?? 0))
                                    <span class="badge bg-danger ms-2">{{ $unread[$kasus->id] }}</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($kasus->judul, 40) }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $kasus->prioritas === 'Tinggi' ? 'bg-danger' : ($kasus->prioritas === 'Sedang' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                    {{ $kasus->prioritas }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $kasus->warna_badge }} rounded-pill px-3">
                                    {{ $kasus->label_status }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $kasus->created_at->format('d M Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('bk.laporan.detail', $kasus->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
