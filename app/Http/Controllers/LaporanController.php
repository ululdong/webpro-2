<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FileLaporan;
use App\Models\Laporan;
use App\Models\Pesan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();

        $laporan = Laporan::where(function ($query) use ($siswa) {
                $query->where('dibuat_oleh_siswa_id', $siswa->id)
                    ->orWhere('siswa_id', $siswa->id);
            })
            ->latest()
            ->paginate(10);

        return view('laporan.index', compact('laporan'));
    }

    public function create()
    {
        $categories = DB::table('kategori_laporan')->orderBy('nama')->pluck('nama');
        $faculties = DB::table('fakultas')->orderBy('nama')->pluck('nama');

        return view('laporan.create', compact('categories', 'faculties'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'nullable|string|max:255',
            'kategori' => 'required|string|max:255',
            'mode' => 'required|in:anonim,teridentifikasi',
            'tanggal_kejadian' => 'nullable|date',
            'waktu_kejadian' => 'nullable|date_format:H:i',
            'lokasi' => 'nullable|string|max:255',
            'jenis_korban' => 'required_if:mode,teridentifikasi|nullable|in:diri-sendiri,siswa-lain,beberapa-korban',
            'nama_korban' => 'nullable|string|max:255',
            'nama_pelaku' => 'nullable|string|max:255',
            'hubungan_pelaku' => 'nullable|string|max:255',
            'kelas_pelaku' => 'nullable|string|max:255',
            'deskripsi_pelaku' => 'nullable|string',
            'deskripsi_kejadian' => 'required|string',
            'lampiran.*' => 'nullable|file|max:10240',
        ]);
        unset($data['lampiran']);

        if ($data['mode'] === 'anonim' || ($data['jenis_korban'] ?? null) === 'diri-sendiri') {
            $data['jenis_korban'] = 'diri-sendiri';
            $data['nama_korban'] = null;
        }

        $kodeKasus = $this->buatKodeKasus();

        $laporan = Laporan::create([
            ...$data,
            'judul' => $data['judul'] ?? 'Laporan ' . $kodeKasus,
            'siswa_id' => $data['mode'] === 'anonim' ? null : Auth::guard('siswa')->id(),
            'dibuat_oleh_siswa_id' => Auth::guard('siswa')->id(),
            'kode_kasus' => $kodeKasus,
            'status' => 'dikirim',
            'prioritas' => 'Sedang',
        ]);

        foreach ($request->file('lampiran', []) as $file) {
            $path = $file->store('lampiran-laporan', 'public');

            FileLaporan::create([
                'laporan_id' => $laporan->id,
                'nama_asli' => $file->getClientOriginalName(),
                'path' => $path,
                'tipe' => $file->getMimeType(),
            ]);
        }

        return redirect()->route('laporan.lacak', $laporan)
            ->with('sukses', 'Laporan berhasil dikirim.');
    }

    public function lacak($id)
    {
        $laporan = Laporan::with(['file', 'bk', 'catatan.konselor', 'pesan.bk', 'pesan.siswa'])
            ->findOrFail($id);

        Pesan::where('laporan_id', $laporan->id)
            ->where('pengirim', 'bk')
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        $pesanKasus = $laporan->pesan()
            ->with(['bk', 'siswa'])
            ->orderBy('created_at')
            ->get();

        return view('laporan.lacak', compact('laporan', 'pesanKasus'));
    }

    private function buatKodeKasus(): string
    {
        $prefix = 'RPT-' . now()->format('Ymd') . '-';
        $nomor = Laporan::whereDate('created_at', today())->count() + 1;

        return $prefix . str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
    }
}
