@extends('layouts.app')
@section('judul', 'Lacak Laporan')

@section('konten')
<div class="mb-4">
    <h4 class="fw-bold mb-1">{{ $laporan->judul }}</h4>
    <p class="text-muted">ID Laporan: {{ $laporan->id }} · {{ $laporan->created_at->format('d M Y') }}</p>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">Detail Laporan</div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-{{ $laporan->warna_badge }} rounded-pill px-3">{{ $laporan->label_status }}</span>
                    <span class="badge bg-secondary rounded-pill px-3">{{ $laporan->prioritas }}</span>
                </div>
                <p class="mb-2"><strong>Kategori:</strong> {{ $laporan->kategori }}</p>
                <p class="mb-2"><strong>Mode:</strong> {{ $laporan->mode === 'anonim' ? 'Anonim' : 'Dengan identitas' }}</p>
                <p class="mb-2"><strong>Korban:</strong>
                    @if($laporan->mode === 'anonim')
                        Anonim
                    @elseif(($laporan->jenis_korban ?? null) === 'diri-sendiri')
                        {{ $laporan->pelapor?->nama ?? ($laporan->nama_korban ?? '-') }}
                    @else
                        {{ $laporan->nama_korban ?? '-' }}
                    @endif
                </p>
                <p class="mb-2"><strong>Lokasi:</strong> {{ $laporan->lokasi ?? '-' }}</p>
                <p class="mb-2"><strong>Kejadian:</strong> {{ $laporan->tanggal_kejadian ?? '-' }} {{ $laporan->waktu_kejadian ?? '' }}</p>
                <hr>
                <p class="mb-0">{{ $laporan->deskripsi_kejadian }}</p>
            </div>
        </div>

        @php
            $gambarLampiran = $laporan->file->filter(fn($file) => \Illuminate\Support\Str::startsWith($file->tipe ?? '', 'image/'))->values();
            $dokumenLampiran = $laporan->file->reject(fn($file) => \Illuminate\Support\Str::startsWith($file->tipe ?? '', 'image/'))->values();
        @endphp

        @if($gambarLampiran->isNotEmpty() || $dokumenLampiran->isNotEmpty())
            <div class="card mb-4">
                <div class="card-header">Lampiran</div>
                <div class="card-body">
                    @if($gambarLampiran->isNotEmpty())
                        <div class="row g-2 mb-3">
                            @foreach($gambarLampiran as $index => $file)
                                @php $url = \Illuminate\Support\Facades\Storage::url($file->path); @endphp
                                <div class="col-6 col-md-4">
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
                        <a href="{{ \Illuminate\Support\Facades\Storage::url($file->path) }}" target="_blank" class="d-block mb-2">
                            {{ $file->nama_asli }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header">Catatan BK</div>
            <div class="card-body">
                @forelse($laporan->catatan as $catatan)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="fw-semibold">{{ $catatan->konselor?->nama ?? 'BK' }}</div>
                        <div class="text-muted mb-2">{{ $catatan->created_at->format('d M Y H:i') }}</div>
                        <div>{{ $catatan->isi_catatan }}</div>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada catatan.</p>
                @endforelse
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">Pesan Kasus</div>
            <div class="card-body">
                @if(!$laporan->bk)
                    <p class="text-muted mb-0">Pesan dapat dikirim setelah laporan ditugaskan ke konselor BK.</p>
                @else
                    <div class="d-flex flex-column gap-3 mb-3">
                        @forelse($pesanKasus as $p)
                            @php
                                $pesanSaya = in_array($p->pengirim, ['siswa', 'anonim'], true);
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

                    <form action="{{ route('laporan.pesan.kirim', $laporan) }}" method="POST">
                        @csrf
                        <div class="d-flex gap-2">
                            <input type="text" name="isi" class="form-control" placeholder="Ketik pesan untuk konselor BK..." required>
                            <button type="submit" class="btn btn-primary" data-confirm="Kirim pesan ini ke konselor BK?"> <i class="bi bi-send"></i></button>
                        </div>
                        @if($laporan->mode === 'anonim')
                            <p class="text-muted mt-1 mb-0">Pesan Anda akan tampil sebagai Pelapor Anonim.</p>
                        @endif
                    </form>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Konselor BK</div>
            <div class="card-body">
                @if($laporan->bk)
                    <div class="fw-semibold">{{ $laporan->bk->nama }}</div>
                    <div class="text-muted">{{ $laporan->bk->jabatan }}</div>
                @else
                    <p class="text-muted mb-0">Belum ditugaskan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
