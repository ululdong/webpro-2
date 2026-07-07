@extends('layouts.guest')
@section('judul', 'Masuk Siswa')

@section('konten')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-light py-5 px-3">
    <div class="w-100" style="max-width: 420px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 bg-primary" style="width: 56px; height: 56px;">
                <i class="bi bi-person-fill text-white fs-5"></i>
            </div>
            <h4 class="fw-bold mb-1">Selamat datang kembali</h4>
            <p class="text-muted">Masuk ke akun siswa Anda</p>
        </div>

        <div class="card shadow-sm rounded-4 border">
            <div class="card-body p-4 bg-white ">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="anda@kampus.ac.id" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                    </div>
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
                </form>

                <p class="text-center text-muted mt-3 mb-0">
                    Belum punya akun? <a href="{{ route('register') }}" class="link-primary">Daftar sekarang</a>
                </p>
            </div>
        </div>

        <p class="text-center mt-3 mb-0 text-muted">
            Staff BK / Konselor? <a href="{{ route('bk.login') }}" class="link-primary">Login Portal BK</a>
        </p>
    </div>
</div>
@endsection