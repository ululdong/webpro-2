@extends('layouts.guest')
@section('judul', 'Konfirmasi Kata Sandi')

@section('konten')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5 px-3">
    <div>
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 bg-primary">
                <i class="bi bi-shield-lock text-white fs-5"></i>
            </div>
            <h4 class="fw-bold mb-1">Konfirmasi akses</h4>
            <p class="text-muted">Masukkan kata sandi Anda untuk melanjutkan.</p>
        </div>

        <div class="card p-4">
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form action="{{ url('/confirm-password') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Lanjutkan</button>
            </form>
        </div>
    </div>
</div>
@endsection
