@extends('layouts.app')
@section('judul', 'Detail Laporan')

@section('konten')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">{{ $laporan->judul }}</h4>
        <p class="text-muted">ID Laporan: {{ $laporan->id }} · {{ $laporan->created_at->format('d M Y H:i') }}</p>
    </div>
    <a href="{{ route('bk.laporan') }}" class="btn btn-outline-primary">Kembali</a>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">Informasi Laporan</div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-{{ $laporan->warna_badge }} rounded-pill px-3">{{ $laporan->label_status }}</span>
                    <span class="badge bg-secondary rounded-pill px-3">{{ $laporan->prioritas }}</span>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><strong>Pelapor:</strong> {{ $laporan->pelapor?->nama ?? 'Anonim' }}</div>
                    <div class="col-md-6"><strong>Fakultas Pelapor:</strong> {{ $laporan->pelapor?->fakultas ?? '-' }}</div>
                    <div class="col-md-6"><strong>Kategori:</strong> {{ $laporan->kategori }}</div>
                    <div class="col-md-6"><strong>Lokasi:</strong> {{ $laporan->lokasi ?? '-' }}</div>
                    <div class="col-md-6"><strong>Kejadian:</strong> {{ $laporan->tanggal_kejadian ?? '-' }} {{ $laporan->waktu_kejadian ?? '' }}</div>
                    <div class="col-md-6"><strong>Korban:</strong>
                        @if($laporan->mode === 'anonim')
                            Anonim
                        @elseif(($laporan->jenis_korban ?? null) === 'diri-sendiri')
                            {{ $laporan->pelapor?->nama ?? ($laporan->nama_korban ?? '-') }}
                        @else
                            {{ $laporan->nama_korban ?? '-' }}
                        @endif
                    </div>
                    <div class="col-md-6"><strong>Pelaku:</strong> {{ $laporan->nama_pelaku ?? '-' }}</div>
                </div>
                <hr>
                <h6 class="fw-semibold">Deskripsi Kejadian</h6>
                <p>{{ $laporan->deskripsi_kejadian }}</p>
                @if($laporan->deskripsi_pelaku)
                    <h6 class="fw-semibold">Deskripsi Pelaku</h6>
                    <p class="mb-0">{{ $laporan->deskripsi_pelaku }}</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Catatan Kasus</div>
            <div class="card-body">
                @forelse($laporan->catatan as $catatan)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="fw-semibold">{{ $catatan->konselor?->nama ?? 'BK' }}</div>
                        <div class="text-muted mb-2">{{ $catatan->created_at->format('d M Y H:i') }}</div>
                        <div>{{ $catatan->isi_catatan }}</div>
                    </div>
                @empty
                    <p class="text-muted">Belum ada catatan.</p>
                @endforelse

                @if(!($isAdmin ?? false))
                    <p class="text-muted small">Gunakan formulir "Tindakan BK" untuk memperbarui status dan menambahkan catatan sekaligus.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">{{ ($isAdmin ?? false) ? 'Penugasan Konselor' : 'Tindakan BK' }}</div>
            <div class="card-body">
                @if($isAdmin ?? false)
                    <div class="mb-3 text-muted">
                        Konselor saat ini: {{ $laporan->bk?->nama ?? 'Belum ditugaskan' }}
                    </div>
                    <form action="{{ route('bk.konselor.tugaskan', ['id' => $laporan->id]) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <label class="form-label">Konselor BK</label>
                        <select name="bk_id" class="form-select mb-2" required>
                            @foreach($konselor as $bk)
                                <option value="{{ $bk->id }}" {{ $laporan->bk_id === $bk->id ? 'selected' : '' }}>
                                    {{ $bk->nama }}{{ $bk->fakultas ? ' - ' . $bk->fakultas : '' }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-outline-primary w-100">Tugaskan</button>
                    </form>
                @else
                    <form action="{{ route('bk.laporan.status', ['id' => $laporan->id]) }}" method="POST" class="mb-3">
                        @csrf
                        @method('PATCH')
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select mb-2">
                            @foreach(['dikirim'=>'Dikirim','investigasi'=>'Investigasi','tindakan-diambil'=>'Tindakan Diambil','selesai'=>'Selesai','tertunda'=>'Tidak Valid'] as $value => $label)
                                <option value="{{ $value }}" {{ $laporan->status === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>

                        <div class="mb-2">
                            <label class="form-label">Catatan (opsional)</label>
                            <textarea name="isi_catatan" class="form-control mb-2" rows="3" placeholder="Tambahkan catatan singkat untuk pelapor atau catatan internal"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Status & Catatan</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header">Lampiran</div>
            <div class="card-body">
                @php
                    $gambarLampiran = $laporan->file->filter(fn($file) => \Illuminate\Support\Str::startsWith($file->tipe ?? '', 'image/'))->values();
                    $dokumenLampiran = $laporan->file->reject(fn($file) => \Illuminate\Support\Str::startsWith($file->tipe ?? '', 'image/'))->values();
                @endphp

                @if($gambarLampiran->isNotEmpty())
                    <div class="row g-2 mb-3">
                        @foreach($gambarLampiran as $file)
                            @php $url = \Illuminate\Support\Facades\Storage::url($file->path); @endphp
                            <div class="col-6">
                                <button type="button" class="border-0 bg-transparent p-0 w-100"
                                        data-bs-toggle="modal" data-bs-target="#modalLampiran{{ $file->id }}">
                                    <img src="{{ $url }}" alt="{{ $file->nama_asli }}"
                                         class="img-fluid rounded-3 border">
                                </button>
                            </div>

                            <div class="modal fade" id="modalLampiran{{ $file->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title">{{ $file->nama_asli }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img src="{{ $url }}" alt="{{ $file->nama_asli }}" class="img-fluid rounded">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @foreach($dokumenLampiran as $file)
                    <a href="{{ \Illuminate\Support\Facades\Storage::url($file->path) }}" target="_blank" class="d-block mb-2">{{ $file->nama_asli }}</a>
                @endforeach

                @if($gambarLampiran->isEmpty() && $dokumenLampiran->isEmpty())
                    <p class="text-muted mb-0">Tidak ada lampiran.</p>
                @endif
            </div>
        </div>

        @if(!($isAdmin ?? false))
            <div class="card mt-4">
                <div class="card-header">Pesan Pelapor</div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3 mb-3">
                        @forelse($pesanKasus as $p)
                            @php
                                $pesanSaya = $p->pengirim === 'bk';
                                $namaPengirim = match($p->pengirim) {
                                    'bk' => $p->bk?->nama ?? 'BK',
                                    'anonim' => 'Pelapor Anonim',
                                    default => $p->siswa?->nama ?? 'Pelapor',
                                };
                            @endphp
                            <div class="d-flex {{ $pesanSaya ? 'justify-content-end' : 'justify-content-start' }}">
                                <div>
                                    <div class="text-muted mb-1 {{ $pesanSaya ? 'text-end' : '' }}">{{ $namaPengirim }}</div>
                                    <div class="px-3 py-2 rounded-3 {{ $pesanSaya ? 'bg-primary text-white' : 'bg-light border' }}">
                                        {{ $p->isi }}
                                    </div>
                                    <div class="text-muted mt-1 {{ $pesanSaya ? 'text-end' : '' }}">
                                        {{ $p->created_at->format('d M Y H:i') }}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted mb-0">Belum ada pesan untuk laporan ini.</p>
                        @endforelse
                    </div>

                    <form action="{{ route('bk.laporan.pesan.kirim', ['id' => $laporan->id]) }}" method="POST">
                        @csrf
                        <div class="d-flex gap-2">
                            <input type="text" name="isi" class="form-control" placeholder="Ketik pesan kepada pelapor..." required>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i></button>
                        </div>
                        @if($laporan->mode === 'anonim')
                            <p class="text-muted mt-1 mb-0">Identitas pelapor disembunyikan. Percakapan tetap terhubung ke laporan ini.</p>
                        @endif
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
