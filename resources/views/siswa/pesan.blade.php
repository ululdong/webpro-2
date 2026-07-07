@extends('layouts.app')
@section('judul', 'Pesan')

@section('konten')
@php
    $modeBk = $modeBk ?? false;
    $labelKontak = $modeBk ? 'Siswa' : 'Konselor BK';
@endphp

<div class="mb-4">
    <h4 class="fw-bold mb-1">Pesan</h4>
    <p class="text-muted">
        {{ $modeBk ? 'Komunikasi dengan siswa' : 'Komunikasi dengan konselor BK Anda' }}
    </p>
</div>

<div class="card">
    <div class="row g-0 h-100">
        <div class="col-md-4 border-end h-100 d-flex flex-column">
            <div class="p-3 border-bottom">
                <input type="text" class="form-control" placeholder="Cari percakapan...">
            </div>

            <div class="p-3 border-bottom bg-light">
                <p class="text-muted mb-2">
                    {{ $modeBk ? 'SISWA TERDAFTAR' : 'KONSELOR BK TERSEDIA' }}
                </p>
                @foreach($kontak as $k)
                <a href="{{ route($modeBk ? 'bk.pesan.show' : 'pesan.show', $k->id) }}"
                   class="d-flex align-items-center gap-2 p-2 rounded-3 text-decoration-none mb-1
                   {{ isset($lawanbicara) && $lawanbicara->id == $k->id ? 'bg-primary bg-opacity-10' : 'hover-bg' }}">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0">
                        {{ strtoupper(substr($k->nama, 0, 2)) }}
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold text-dark">{{ $k->nama }}</div>
                        <div class="text-muted">{{ $labelKontak }}</div>
                    </div>
                    <span class="rounded-circle bg-success"></span>
                </a>
                @endforeach
            </div>

            <div class="flex-grow-1 overflow-auto">
                @forelse($percakapan as $pesanList)
                    @php
                        $pesanTerakhir = $pesanList->first();
                        $lawan = $modeBk ? $pesanTerakhir->siswa : $pesanTerakhir->bk;
                        $belumDibaca = $pesanList
                            ->where('pengirim', $modeBk ? 'siswa' : 'bk')
                            ->whereNull('dibaca_pada')
                            ->count();
                    @endphp
                    @if($lawan)
                    <a href="{{ route($modeBk ? 'bk.pesan.show' : 'pesan.show', $lawan->id) }}"
                       class="d-flex align-items-start gap-3 p-3 text-decoration-none border-bottom
                       {{ isset($lawanbicara) && $lawanbicara->id == $lawan->id ? 'bg-primary bg-opacity-10' : '' }}">
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0">
                            {{ strtoupper(substr($lawan->nama, 0, 2)) }}
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold text-dark">{{ $lawan->nama }}</span>
                                <span class="text-muted">
                                    {{ $pesanTerakhir->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <div class="text-muted text-truncate">
                                {{ \Illuminate\Support\Str::limit($pesanTerakhir->isi, 40) }}
                            </div>
                        </div>
                        @if($belumDibaca > 0)
                            <span class="badge bg-primary rounded-pill">{{ $belumDibaca }}</span>
                        @endif
                    </a>
                    @endif
                @empty
                    <div class="text-center py-4 text-muted">
                        Belum ada percakapan
                    </div>
                @endforelse
            </div>
        </div>

        <div class="col-md-8 h-100 d-flex flex-column">
            @if(isset($lawanbicara))
                <div class="p-3 border-bottom d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold">
                        {{ strtoupper(substr($lawanbicara->nama, 0, 2)) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $lawanbicara->nama }}</div>
                        <div class="text-muted d-flex align-items-center gap-1">
                            <span class="rounded-circle bg-success d-inline-block"></span>
                            {{ $labelKontak }} &middot; Online
                        </div>
                    </div>
                </div>

                <div class="flex-grow-1 overflow-auto p-4 d-flex flex-column gap-3" id="chatArea">
                    @if(isset($pesan) && $pesan->isNotEmpty())
                        @foreach($pesan as $p)
                        @php
                            $pesanSaya = $p->pengirim === ($modeBk ? 'bk' : 'siswa');
                            $pengirimPesan = $p->pengirim === 'bk' ? $p->bk : $p->siswa;
                        @endphp
                        <div class="d-flex {{ $pesanSaya ? 'justify-content-end' : 'justify-content-start' }} gap-2">
                            @if(!$pesanSaya && $pengirimPesan)
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0">
                                    {{ strtoupper(substr($pengirimPesan->nama, 0, 2)) }}
                                </div>
                            @endif
                            <div>
                                <div class="px-3 py-2 rounded-3 {{ $pesanSaya ? 'bg-primary text-white' : 'bg-white border' }}">
                                        {{ $p->isi }}
                                    </div>
                                <div class="text-muted mt-1 {{ $pesanSaya ? 'text-end' : '' }}">
                                    {{ $p->created_at->format('H:i') }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center text-muted my-auto">
                            <i class="bi bi-chat-dots fs-1 d-block mb-2"></i>
                            Mulai percakapan dengan {{ $lawanbicara->nama }}
                        </div>
                    @endif
                </div>

                <div class="p-3 border-top bg-white">
                    @if(session('sukses'))
                        <div class="alert alert-success py-2 mb-2">
                            {{ session('sukses') }}
                        </div>
                    @endif
                    <form action="{{ route($modeBk ? 'bk.pesan.kirim' : 'pesan.kirim', $lawanbicara->id) }}" method="POST">
                        @csrf
                        <div class="d-flex gap-2">
                            <input type="text" name="isi" class="form-control"
                                   placeholder="Ketik pesan Anda..." required
                                   autocomplete="off">
                            <button type="submit" class="btn btn-primary px-3">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                        <p class="text-muted mt-1 mb-0">
                            <i class="bi bi-lock me-1"></i>Pesan dienkripsi dan aman
                        </p>
                    </form>
                </div>
            @else
                <div class="flex-grow-1 d-flex align-items-center justify-content-center text-center text-muted">
                    <div>
                        <i class="bi bi-chat-dots fs-1 d-block mb-3"></i>
                        <h6 class="fw-semibold text-dark">Pilih percakapan</h6>
                        <p>Pilih {{ strtolower($labelKontak) }} di sebelah kiri untuk memulai chat</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const chatArea = document.getElementById('chatArea');
    if (chatArea) chatArea.scrollTop = chatArea.scrollHeight;
</script>
@endsection
