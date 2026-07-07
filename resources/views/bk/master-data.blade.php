@extends('layouts.app')
@section('judul', 'Master Data')

@section('konten')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Master Data</h4>
    <p class="text-muted">Kelola kategori laporan dan fakultas yang tersedia di sistem.</p>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Kategori Laporan</div>
            <div class="card-body">
                <form action="{{ route('bk.master-data.kategori.store') }}" method="POST" class="mb-3">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="nama" class="form-control" placeholder="Tambah kategori" required>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
                <ul class="list-group">
                    @forelse($categories as $category)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $category->nama }}</span>
                            <form action="{{ route('bk.master-data.kategori.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada kategori.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Fakultas</div>
            <div class="card-body">
                <form action="{{ route('bk.master-data.fakultas.store') }}" method="POST" class="mb-3">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="nama" class="form-control" placeholder="Tambah fakultas" required>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
                <ul class="list-group">
                    @forelse($faculties as $faculty)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $faculty->nama }}</span>
                            <form action="{{ route('bk.master-data.fakultas.destroy', $faculty->id) }}" method="POST" onsubmit="return confirm('Hapus fakultas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada fakultas.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
