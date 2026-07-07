@extends('layouts.guest')
@section('judul', 'Daftar Akun')

@section('konten')
<div class="min-vh-100 d-flex align-items-center justify-content-center py-5 px-3">
    <div>

        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3 bg-primary">
                <i class="bi bi-shield-check text-white fs-5"></i>
            </div>
            <h4 class="fw-bold mb-1">Buat akun Anda</h4>
            <p class="text-muted">Bergabung dan laporkan perundungan dengan aman</p>
        </div>

        <div class="card p-4">
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control"
                               placeholder="Nama lengkap Anda"
                               value="{{ old('nama') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NIM / NIS</label>
                        <input type="text" name="nim" class="form-control"
                               placeholder="STU-2026-001"
                               value="{{ old('nim') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control"
                               placeholder="anda@kampus.ac.id"
                               value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="tel" name="telepon" class="form-control"
                               placeholder="+62 812-0000-0000"
                               value="{{ old('telepon') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fakultas / Jurusan</label>
                        <select name="fakultas" class="form-select">
                            <option value="">Pilih fakultas</option>
                            @foreach(['Teknik','Sains & Ilmu','Bisnis','Hukum','Kedokteran','Pendidikan','Lainnya'] as $f)
                                <option value="{{ $f }}" {{ old('fakultas') == $f ? 'selected' : '' }}>
                                    {{ $f }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kata Sandi <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Min. 8 karakter" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control"
                               placeholder="Ulangi kata sandi" required>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="setuju" required>
                            <label class="form-check-label" for="setuju">
                                Saya menyetujui <a href="#">Syarat Layanan</a>
                                dan <a href="#">Kebijakan Privasi</a>
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Buat Akun
                        </button>
                    </div>
                </div>
            </form>

            <p class="text-center text-muted mt-3 mb-0">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
    