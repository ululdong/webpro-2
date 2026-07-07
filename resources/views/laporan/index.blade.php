@extends('layouts.app')
@section( 'Judul', 'Laporan Saya')

@section('konten')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">Laporan Saya</h4>
        <p class="text-muted">Pantau semua laporan yang pernah Anda kirim.</p>
    </div>
    <a href="{{ route('laporan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Buat Laporan
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($laporan->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">Belum ada laporan</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">ID Laporan</th>
                            <th>Judul</th>
                            <th>Mode</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporan as $item)
                            <tr>
                                <td class="px-4 py-3 fw-semibold">{{ $item->id }}</td>
                                <td>{{ $item->judul }}</td>
                                <td>
                                    <span class="badge {{ $item->mode === 'anonim' ? 'bg-secondary' : 'bg-info' }} rounded-pill px-3">
                                        {{ $item->mode === 'anonim' ? 'Anonim' : 'Dengan identitas' }}
                                    </span>
                                </td>
                                <td>{{ $item->kategori }}</td>
                                <td><span class="badge bg-{{ $item->warna_badge }} rounded-pill px-3">{{ $item->label_status }}</span></td>
                                <td class="text-muted">{{ $item->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('laporan.lacak', $item) }}" class="btn btn-sm btn-outline-primary">Lacak</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-top">{{ $laporan->links() }}</div>
        @endif
    </div>
</div>
@endsection
