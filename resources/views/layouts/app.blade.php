<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cepu — @yield('judul', 'Sistem Pelaporan Perundungan')</title>

    <!-- Bootstrap 5 lokal -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Bootstrap Icons lokal -->
    <link href="{{ asset('assets/vendors/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    @yield('styles')
</head>
<body>
@php
    $adalahBk = request()->routeIs('bk.*') || (auth('bk')->check() && !auth('siswa')->check());
    $akunAktif = $adalahBk ? auth('bk')->user() : auth('siswa')->user();
    $jumlahNotifikasi = $akunAktif ? $akunAktif->notifikasi()->whereNull('dibaca_pada')->count() : 0;
    $jumlahPesanBelumDibaca = 0;
    $inisialAkun = 'US';
    $namaAkun = 'Pengguna';
    $roleLabel = 'Pengguna';

    if ($akunAktif) {
        $jumlahPesanBelumDibaca = $akunAktif->pesan()
            ->whereIn('pengirim', $adalahBk ? ['siswa', 'anonim'] : ['bk'])
            ->whereNull('dibaca_pada')
            ->count();

        $inisialAkun = strtoupper(substr($akunAktif->nama, 0, 2));
        $namaAkun = $akunAktif->nama;
        $roleLabel = $adalahBk ? 'Konselor BK' : 'Siswa';
    }
@endphp

<div class="d-flex">
    <nav class="collapse d-md-block bg-white border-end" id="sidebarMenu" style="width: 260px; min-width: 260px; flex-shrink: 0; min-height:100vh;">
        <div class="d-flex flex-column p-3 h-100">
            <a href="{{ route($adalahBk ? 'bk.dashboard' : 'dashboard') }}" class="d-flex align-items-center mb-4 text-decoration-none text-dark">
                <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="ms-3">
                    <div class="fw-bold">Cepu</div>
                    <small class="text-muted">Portal {{ $adalahBk ? 'BK' : 'Siswa' }}</small>
                </div>
            </a>
            <ul class="nav nav-pills flex-column mb-auto">
                @if($adalahBk)
                    <li class="nav-item mb-1">
                        <a href="{{ route('bk.dashboard') }}" class="nav-link d-flex align-items-center text-nowrap px-3 {{ request()->routeIs('bk.dashboard') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dasbor BK
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('bk.laporan') }}" class="nav-link d-flex align-items-center text-nowrap px-3 {{ request()->routeIs('bk.laporan*') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Semua Laporan
                        </a>
                    </li>
                    @if($adalahBk && $akunAktif->isAdmin())
                        <li class="nav-item mb-1">
                            <a href="{{ route('bk.konselor.create') }}" class="nav-link d-flex align-items-center text-nowrap px-3 {{ request()->routeIs('bk.konselor.create') ? 'active' : 'text-dark' }}">
                                <i class="bi bi-person-plus me-2"></i>
                                <span>Tambah Akun BK</span>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item mb-1">
                        <a href="{{ route('bk.pesan.index') }}" class="nav-link d-flex justify-content-between align-items-center text-nowrap px-3 {{ request()->routeIs('bk.pesan*') ? 'active' : 'text-dark' }}">
                            <span class="d-flex align-items-center"><i class="bi bi-chat-dots me-2"></i>Pesan</span>
                            @if($jumlahPesanBelumDibaca > 0)
                                <span class="badge bg-primary rounded-pill">{{ $jumlahPesanBelumDibaca }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('bk.notifikasi.index') }}" class="nav-link d-flex justify-content-between align-items-center text-nowrap px-3 {{ request()->routeIs('bk.notifikasi*') ? 'active' : 'text-dark' }}">
                            <span class="d-flex align-items-center"><i class="bi bi-bell me-2"></i> Notifikasi</span>
                            @if($jumlahNotifikasi > 0)
                                <span class="badge bg-primary rounded-pill">{{ $jumlahNotifikasi }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('bk.profil.index') }}" class="nav-link d-flex align-items-center text-nowrap px-3 {{ request()->routeIs('bk.profil*') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-person me-2"></i> Profil
                        </a>
                    </li>
                @else
                    <li class="nav-item mb-1">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dasbor
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('laporan.create') }}" class="nav-link {{ request()->routeIs('laporan.create') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-plus-circle me-2"></i> Buat Laporan
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.index') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-list-ul me-2"></i> Laporan Saya
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('pesan.index') }}" class="nav-link {{ request()->routeIs('pesan*') ? 'active' : 'text-dark' }} d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-chat-dots me-2"></i> Pesan</span>
                            @if($jumlahPesanBelumDibaca > 0)
                                <span class="badge bg-primary rounded-pill">{{ $jumlahPesanBelumDibaca }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('notifikasi.index') }}" class="nav-link {{ request()->routeIs('notifikasi*') ? 'active' : 'text-dark' }} d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-bell me-2"></i> Notifikasi</span>
                            @if($jumlahNotifikasi > 0)
                                <span class="badge bg-primary rounded-pill">{{ $jumlahNotifikasi }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('bantuan.index') }}" class="nav-link {{ request()->routeIs('bantuan*') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-question-circle me-2"></i> Pusat Bantuan
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('komunitas.index') }}" class="nav-link {{ request()->routeIs('komunitas*') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-people me-2"></i> Komunitas
                        </a>
                    </li>
                    <li class="nav-item mb-1">
                        <a href="{{ route('profil.index') }}" class="nav-link {{ request()->routeIs('profil*') ? 'active' : 'text-dark' }}">
                            <i class="bi bi-person me-2"></i> Profil
                        </a>
                    </li>
                @endif
            </ul>
            <hr>
            <div class="mt-auto">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        {{ $inisialAkun }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $namaAkun }}</div>
                        <small class="text-muted">{{ $roleLabel }}</small>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-link text-danger p-0"> <i class="bi bi-box-arrow-left me-1"></i> Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="flex-grow-1">
        <div class="d-flex d-md-none align-items-center justify-content-between border-bottom p-3">
            <span class="fw-bold">Cepu</span>
            <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-expanded="false" aria-controls="#sidebarMenu">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <div class="container-fluid py-4">
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('konten')
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-confirm]').forEach(function (element) {
            element.addEventListener('click', function (event) {
                var pesan = element.getAttribute('data-confirm');
                if (!window.confirm(pesan)) {
                    event.preventDefault();
                }
            });
        });
    });
</script>
@yield('scripts')
</body>
</html>