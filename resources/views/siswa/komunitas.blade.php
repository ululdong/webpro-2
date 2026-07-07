@extends('layouts.app')
@section('judul', 'Komunitas')

@section('konten')
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
        <div>
            <h4 class="fw-bold mb-1">Komunitas</h4>
            <p class="text-muted mb-0">Ruang diskusi siswa untuk berbagi pengalaman umum dan dukungan.</p>
        </div>
        <a href="#buatTopik" class="btn btn-primary">Buat Topik Baru</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4" id="buatTopik">
            <div class="card-header">Buat Topik Baru</div>
            <div class="card-body">
                <form action="{{ route('komunitas.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Topik</label>
                        <input type="text" id="judul" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" maxlength="120" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="isi" class="form-label">Deskripsi Awal</label>
                        <textarea id="isi" name="isi" class="form-control @error('isi') is-invalid @enderror" rows="5" maxlength="2000" required>{{ old('isi') }}</textarea>
                        @error('isi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="anonim" name="anonim" {{ old('anonim') ? 'checked' : '' }}>
                        <label class="form-check-label" for="anonim">Publikasikan sebagai anonim</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Publikasikan Topik</button>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Daftar Topik Komunitas</div>
            <div class="list-group list-group-flush">
                @forelse($threads as $thread)
                    <a href="{{ route('komunitas.show', $thread) }}" class="list-group-item list-group-item-action py-3">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div class="min-w-0">
                                <h6 class="mb-1 text-truncate">{{ $thread->judul }}</h6>
                                <div class="text-muted small">
                                    oleh {{ $thread->anonim ? 'Anonim' : $thread->author->nama }} · {{ $thread->comments_count }} komentar · {{ $thread->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <span class="badge bg-secondary rounded-pill">{{ $thread->created_at->format('d M Y') }}</span>
                        </div>
                    </a>
                @empty
                    <div class="list-group-item py-5 text-center text-muted">
                        Belum ada topik komunitas. Buat topik pertama sekarang.
                    </div>
                @endforelse
            </div>
        </div>

        <div>
            {{ $threads->links() }}
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Pedoman Diskusi</div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i>Jaga sopan santun saat berdiskusi.</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i>Jangan bagikan detail pribadi atau kasus individu.</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i>Fokus pada dukungan dan solusi umum.</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i>Gunakan bahasa yang menghargai semua siswa.</li>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Tentang Komunitas</div>
            <div class="card-body">
                <p class="text-muted mb-0">Ruang ini untuk mendiskusikan topik umum dan saling membantu antar siswa, tanpa menggantikan peran BK dalam penanganan kasus.</p>
            </div>
        </div>
    </div>
</div>
@endsection
