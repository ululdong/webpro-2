@extends('layouts.guest')
@section('judul', 'Masuk Portal BK')

@section('konten')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-dark text-light py-5 px-3">
    <div class="card shadow-lg rounded-4 w-100 bg-dark border-secondary" style="max-width: 420px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 bg-info" style="width: 64px; height: 64px;">
                    <i class="bi bi-shield-check text-white fs-3"></i>
                </div>
                <span class="badge bg-info text-dark mb-2 rounded-pill px-3 py-2">Portal BK</span>
                <h4 class="fw-bold text-white mb-1">Masuk Portal BK</h4>
                <p class="text-white-50">Hanya untuk konselor dan staf BK yang berwenang</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('bk.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-white">Alamat Email</label>
                    <input type="email" name="email" class="form-control bg-secondary text-white border-0" placeholder="konselor@kampus.ac.id" value="{{ old('email') }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-white">Kata Sandi</label>
                    <input type="password" name="password" class="form-control bg-secondary text-white border-0" placeholder="Masukkan kata sandi" required>
                </div>
                <button type="submit" class="btn btn-info w-100 py-2">Masuk ke Portal BK</button>
            </form>

            <p class="text-center mt-3 mb-0 text-white-50">
                Akun siswa? <a href="{{ route('login') }}" class="link-info">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
