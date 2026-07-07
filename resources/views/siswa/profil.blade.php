@extends('layouts.app')
@section('judul', 'Profil')

@section('konten')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Profil</h4>
    <p class="text-muted">Kelola data pribadi, kontak, dan kata sandi Anda.</p>
</div>

@php
    $updateRoute = $modeBk ? route('bk.profil.update', [], false) : route('profil.update', [], false);
    $passwordRoute = $modeBk ? route('bk.profil.password', [], false) : route('profil.password', [], false);
@endphp

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Informasi akun</div>
            <div class="card-body">
                <form action="{{ $updateRoute }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $user->telepon) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fakultas</label>
                            <input type="text" name="fakultas" class="form-control" value="{{ old('fakultas', $user->fakultas) }}">
                        </div>
                        <div class="col-md-6">
                            @if($modeBk)
                                <label class="form-label">NIP</label>
                                <input type="text" name="nip" class="form-control" value="{{ old('nip', $user->nip) }}">
                            @else
                                <label class="form-label">NIM</label>
                                <input type="text" name="nim" class="form-control" value="{{ old('nim', $user->nim) }}">
                            @endif
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Simpan profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-header">Ubah kata sandi</div>
            <div class="card-body">
                <form action="{{ $passwordRoute }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Kata sandi lama</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kata sandi baru</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi kata sandi</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Ubah kata sandi</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Hapus akun</div>
            <div class="card-body">
                <p class="text-muted small mb-3">Tindakan ini akan menghapus akun secara permanen.</p>
                <form action="{{ route('profil.destroy') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="mb-3">
                        <label class="form-label">Kata sandi</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-danger w-100">Hapus akun</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
