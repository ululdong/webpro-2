@extends('layouts.app')
@section('judul', 'Buat Laporan')

@section('konten')
<div class="mb-4">
    <h4 class="fw-bold mb-1 text-primary">Buat Laporan</h4>
    <p class="text-muted">Isi informasi kejadian dengan jelas agar BK dapat menindaklanjuti.</p>
</div>

<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Mode</label>
                <select name="mode" id="modeLaporan" class="form-select" required>
                    <option value="teridentifikasi" {{ old('mode', 'teridentifikasi') === 'teridentifikasi' ? 'selected' : '' }}>Dengan identitas</option>
                    <option value="anonim" {{ old('mode') === 'anonim' ? 'selected' : '' }}>Anonim</option>
                </select>
            </div>
            <div class="col-12" id="dataPelapor">
                <div class="border rounded-3 p-3 bg-light">
                    <div class="fw-semibold mb-2">Data Pelapor</div>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" value="{{ auth('siswa')->user()->nama }}" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="{{ auth('siswa')->user()->email }}" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fakultas</label>
                            <input type="text" class="form-control" value="{{ auth('siswa')->user()->fakultas ?? '-' }}" disabled>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    @foreach(($categories ?? collect()) as $kategori)
                        <option value="{{ $kategori }}" {{ old('kategori') === $kategori ? 'selected' : '' }}>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Kejadian</label>
                <input type="date" name="tanggal_kejadian" class="form-control" value="{{ old('tanggal_kejadian') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Waktu Kejadian</label>
                <input type="time" name="waktu_kejadian" class="form-control" value="{{ old('waktu_kejadian') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi') }}">
            </div>
            <div class="col-12 row g-3 m-0 p-0" id="identitasKorbanFields">
                <div class="col-md-6">
                    <label class="form-label">Jenis Korban</label>
                    <select name="jenis_korban" id="jenisKorban" class="form-select">
                        @foreach(['diri-sendiri' => 'Diri sendiri', 'siswa-lain' => 'Siswa lain', 'beberapa-korban' => 'Beberapa korban'] as $value => $label)
                            <option value="{{ $value }}" {{ old('jenis_korban', 'diri-sendiri') === $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6" id="namaKorbanField">
                    <label class="form-label">Nama Korban</label>
                    <input type="text" name="nama_korban" id="namaKorban" class="form-control" value="{{ old('nama_korban') }}">
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Pelaku</label>
                <input type="text" name="nama_pelaku" class="form-control" value="{{ old('nama_pelaku') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Hubungan Pelaku</label>
                <input type="text" name="hubungan_pelaku" class="form-control" value="{{ old('hubungan_pelaku') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kelas Pelaku</label>
                <input type="text" name="kelas_pelaku" class="form-control" value="{{ old('kelas_pelaku') }}">
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi Pelaku</label>
                <textarea name="deskripsi_pelaku" class="form-control" rows="3">{{ old('deskripsi_pelaku') }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi Kejadian</label>
                <textarea name="deskripsi_kejadian" class="form-control" rows="5" required>{{ old('deskripsi_kejadian') }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label">Lampiran</label>
                <input type="file" name="lampiran[]" class="form-control" multiple>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary" data-confirm="Batalkan pembuatan laporan? Perubahan belum disimpan.">Batal</a>
                <button type="submit" class="btn btn-primary" data-confirm="Apakah Anda yakin ingin mengirim laporan ini?">Kirim Laporan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const modeLaporan = document.getElementById('modeLaporan');
    const dataPelapor = document.getElementById('dataPelapor');
    const identitasKorbanFields = document.getElementById('identitasKorbanFields');
    const jenisKorban = document.getElementById('jenisKorban');
    const namaKorbanField = document.getElementById('namaKorbanField');
    const namaKorban = document.getElementById('namaKorban');

    function sinkronkanModeLaporan() {
        const teridentifikasi = modeLaporan.value === 'teridentifikasi';
        const korbanDiriSendiri = jenisKorban.value === 'diri-sendiri';

        dataPelapor.classList.toggle('d-none', !teridentifikasi);
        identitasKorbanFields.classList.toggle('d-none', !teridentifikasi);
        namaKorbanField.classList.toggle('d-none', !teridentifikasi || korbanDiriSendiri);
        jenisKorban.required = teridentifikasi;
        namaKorban.required = teridentifikasi && !korbanDiriSendiri;

        if (!teridentifikasi || korbanDiriSendiri) {
            jenisKorban.value = 'diri-sendiri';
            namaKorban.value = '';
        }
    }

    modeLaporan.addEventListener('change', sinkronkanModeLaporan);
    jenisKorban.addEventListener('change', sinkronkanModeLaporan);
    sinkronkanModeLaporan();
</script>
@endsection
