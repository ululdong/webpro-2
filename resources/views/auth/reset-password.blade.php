@extends('layouts.guest')
@section('judul', 'Buat Kata Sandi Baru')

@section('konten')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5 px-3">
    <div>
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 bg-primary">
                <i class="bi bi-key text-white fs-5"></i>
            </div>
            <h4 class="fw-bold mb-1">Buat kata sandi baru</h4>
            <p class="text-muted">Pilih kata sandi yang aman untuk akun Anda.</p>
        </div>

        <div class="card p-4">
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">
                <div class="mb-3">
                    <label class="form-label">Kata Sandi Baru</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Simpan kata sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection
