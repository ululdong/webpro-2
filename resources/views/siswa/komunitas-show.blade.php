@extends('layouts.app')
@section('judul', $thread->judul)

@section('konten')
<div class="mb-4">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
        <div>
            <h4 class="fw-bold mb-1">{{ $thread->judul }}</h4>
            <div class="text-muted small">
                oleh {{ $thread->anonim ? 'Anonim' : $thread->author->nama }} · {{ $thread->created_at->diffForHumans() }} · {{ $thread->comments->count() }} komentar
            </div>
        </div>
        <a href="{{ route('komunitas.index') }}" class="btn btn-outline-secondary">Kembali ke Komunitas</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <p class="text-muted">{{ $thread->isi }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Komentar</div>
            <div class="list-group list-group-flush">
                @forelse($thread->comments as $comment)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold">{{ $comment->anonim ? 'Anonim' : $comment->author->nama }}</div>
                                <div class="text-muted small">{{ $comment->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <p class="mb-0 mt-2">{{ $comment->isi }}</p>
                    </div>
                @empty
                    <div class="list-group-item text-center text-muted">
                        Belum ada komentar. Jadilah yang pertama merespons.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="card-header">Tulis Komentar</div>
            <div class="card-body">
                <form action="{{ route('komunitas.komentar.store', $thread) }}" method="POST">
                    @csrf
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="anonim" name="anonim" value="1" {{ old('anonim') ? 'checked' : '' }}>
                        <label class="form-check-label" for="anonim">Komentar anonim</label>
                    </div>
                    <div class="mb-3">
                        <label for="isi" class="form-label">Komentar Anda</label>
                        <textarea id="isi" name="isi" class="form-control @error('isi') is-invalid @enderror" rows="4" required>{{ old('isi') }}</textarea>
                        @error('isi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Komentar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">Aturan Komunitas</div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i>Hormati semua peserta diskusi.</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i>Jangan sebarkan data pribadi atau informasi sensitif.</li>
                    <li class="mb-3"><i class="bi bi-check-circle-fill text-primary me-2"></i>Diskusi hanya untuk topik umum dan dukungan.</li>
                    <li><i class="bi bi-check-circle-fill text-primary me-2"></i>BK tidak terlibat di sini, fokus kasus tetap terpisah.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
