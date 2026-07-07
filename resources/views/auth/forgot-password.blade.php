@extends('layouts.guest')
@section('judul', 'Reset Kata Sandi')

@section('konten')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5 px-3">
    <div>
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 bg-primary">
                <i class="bi bi-shield-lock text-white fs-5"></i>
            </div>
            <h4 class="fw-bold mb-1">Lupa kata sandi?</h4>
            <p class="text-muted">Masukkan email Anda untuk menerima tautan reset.</p>
        </div>

        <div class="card p-4">
            @if(session('sukses'))
                <div class="alert alert-success">{{ session('sukses') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Kirim tautan reset</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none">Kembali ke halaman masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection
