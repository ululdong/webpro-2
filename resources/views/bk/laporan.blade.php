@extends('layouts.app')
@section('judul', 'Semua Laporan')

@section('konten')
<div class="mb-4">
    <h4 class="fw-bold mb-1">{{ ($isAdmin ?? false) ? 'Penugasan Laporan' : 'Laporan Ditugaskan' }}</h4>
    <p class="text-muted">
        {{ ($isAdmin ?? false) ? 'Sortir laporan dan pilih konselor sesuai bidang/fakultas' : 'Tangani hanya laporan yang ditugaskan kepada Anda' }}
    </p>
</div>

{{-- Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('bk.laporan') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Cari</label>
                <input type="text" name="cari" class="form-control"
                       placeholder="Cari judul atau ID laporan..."
                       value="{{ request('cari') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach(['dikirim'=>'Dikirim','dalam-tinjauan'=>'Dalam Tinjauan','investigasi'=>'Investigasi','tindakan-diambil'=>'Tindakan Diambil','selesai'=>'Selesai','tertunda'=>'Tidak Valid'] as $val => $label)
                        <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Prioritas</label>
                <select name="prioritas" class="form-select">
                    <option value="">Semua Prioritas</option>
                    @foreach(['Tinggi', 'Sedang', 'Rendah'] as $p)
                        <option value="{{ $p }}" {{ request('prioritas') == $p ? 'selected' : '' }}>
                            {{ $p }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Laporan --}}
<div class="card">
    <div class="card-body p-0">
        @if($laporan->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">Tidak ada laporan ditemukan</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">ID Laporan</th>
                            <th>Judul</th>
                            <th>Fakultas Pelapor</th>
                            <th>Kategori</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Konselor BK</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporan as $item)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="fw-semibold">
                                    {{ $item->id }}
                                </span>
                                @if(!empty($unread[$item->id] ?? 0))
                                    <span class="badge bg-danger ms-2">{{ $unread[$item->id] }}</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($item->judul, 35) }}</td>
                            <td class="text-muted">{{ $item->pelapor?->fakultas ?? '-' }}</td>
                            <td class="text-muted">{{ $item->kategori }}</td>
                            <td>
                                <span class="badge rounded-pill
                                    {{ $item->prioritas === 'Tinggi' ? 'bg-danger' :
                                       ($item->prioritas === 'Sedang' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                    {{ $item->prioritas }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $item->warna_badge }} rounded-pill px-3">
                                    {{ $item->label_status }}
                                </span>
                            </td>
                            <td class="text-muted">
                                {{ $item->bk?->nama ?? 'Belum Ditugaskan' }}
                            </td>
                            <td class="text-muted">{{ $item->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('bk.laporan.detail', $item->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <p class="text-muted mb-0">
                    Menampilkan {{ $laporan->firstItem() }}–{{ $laporan->lastItem() }}
                    dari {{ $laporan->total() }} laporan
                </p>
                {{ $laporan->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
