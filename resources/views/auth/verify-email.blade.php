@extends('layouts.guest')
@section('judul', 'Verifikasi Email')

@section('konten')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5 px-3">
    <div>
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 bg-primary">
                <i class="bi bi-envelope-check text-white fs-5"></i>
            </div>
            <h4 class="fw-bold mb-1">Verifikasi email Anda</h4>
            <p class="text-muted">Silakan cek email Anda untuk konfirmasi akun.</p>
        </div>

        <div class="card p-4">
            <p class="mb-3 text-muted">Kami telah mengirim tautan verifikasi ke alamat email Anda. Setelah selesai, Anda bisa melanjutkan ke dashboard.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary w-100 py-2">Ke dashboard</a>
        </div>
    </div>
</div>
@endsection
