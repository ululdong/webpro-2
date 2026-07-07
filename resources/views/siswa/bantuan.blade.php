@extends('layouts.app')
@section('judul', 'Pusat Bantuan')

@section('konten')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Pusat Bantuan</h4>
    <p class="text-muted">Temukan jawaban cepat dan kontak darurat yang tersedia.</p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Pertanyaan umum</div>
            <div class="card-body">
                <div class="accordion" id="faqAccordion">
                    @foreach($faq as $index => $item)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading{{ $index }}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse{{ $index }}" aria-expanded="false" aria-controls="faqCollapse{{ $index }}">
                                    {{ $item['pertanyaan'] }}
                                </button>
                            </h2>
                            <div id="faqCollapse{{ $index }}" class="accordion-collapse collapse" aria-labelledby="faqHeading{{ $index }}" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    {{ $item['jawaban'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">Kontak penting</div>
            <div class="card-body">
                @foreach($kontak as $item)
                    <div class="border rounded-3 p-3 mb-2">
                        <div class="fw-semibold">{{ $item['nama'] }}</div>
                        <div class="text-muted small">{{ $item['nomor'] }}</div>
                        <div class="text-muted small">{{ $item['jam'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
