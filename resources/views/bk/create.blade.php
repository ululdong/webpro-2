@extends('layouts.app')
@section('judul', 'Tambah Akun BK')

@section('konten')
<div class="d-flex justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Tambah Akun BK</h4>
        <p class="text-muted mb-0">Buat akun BK baru melalui portal admin.</p>
    </div>
    <a href="{{ route('bk.laporan') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('bk.konselor.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label">NIP <span class="text-danger">*</span></label>
                    <input type="text" name="nip" class="form-control" value="{{ old('nip') }}" required>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="tel" name="telepon" class="form-control" value="{{ old('telepon') }}">
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label">Peran <span class="text-danger">*</span></label>
                    <select name="jabatan" class="form-select" required>
                        <option value="">Pilih peran</option>
                        <option value="Konselor BK" {{ old('jabatan') == 'Konselor BK' ? 'selected' : '' }}>Konselor BK</option>
                        <option value="ADMIN" {{ old('jabatan') == 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label">Fakultas</label>
                    <select name="fakultas" class="form-select">
                        <option value="">- Pilih fakultas -</option>
                        @foreach(($faculties ?? collect()) as $fakultas)
                            <option value="{{ $fakultas }}" {{ old('fakultas') === $fakultas ? 'selected' : '' }}>{{ $fakultas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label">Kata Sandi <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <label class="form-label">Konfirmasi Kata Sandi <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Buat Akun BK</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
