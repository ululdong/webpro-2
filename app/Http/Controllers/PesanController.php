<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesan;
use App\Models\Notifikasi;
use App\Models\Bk;
use App\Models\Siswa;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PesanController extends Controller
{
    public function index()
    {
        $siswa = Auth::guard('siswa')->user();

        $percakapan = Pesan::where('siswa_id', $siswa->id)
            ->whereNull('laporan_id')
            ->with(['siswa', 'bk'])
            ->latest()
            ->get()
            ->groupBy('bk_id');

        $kontak = Bk::orderBy('nama')->get();
        $modeBk = false;

        return view('siswa.pesan', compact('percakapan', 'kontak', 'modeBk'));
    }

    public function show($id)
    {
        $siswa = Auth::guard('siswa')->user();
        $lawanbicara = Bk::findOrFail($id);

        $pesan = Pesan::where('siswa_id', $siswa->id)
            ->where('bk_id', $id)
            ->whereNull('laporan_id')
            ->with(['siswa', 'bk'])
            ->orderBy('created_at', 'asc')
            ->get();

        Pesan::where('siswa_id', $siswa->id)
            ->where('bk_id', $id)
            ->whereNull('laporan_id')
            ->where('pengirim', 'bk')
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        $percakapan = Pesan::where('siswa_id', $siswa->id)
            ->whereNull('laporan_id')
            ->with(['siswa', 'bk'])
            ->latest()
            ->get()
            ->groupBy('bk_id');

        $kontak = Bk::orderBy('nama')->get();
        $modeBk = false;

        return view('siswa.pesan', compact('pesan', 'lawanbicara', 'percakapan', 'kontak', 'modeBk'));
    }

    public function indexBK()
    {
        $bk = Auth::guard('bk')->user();

        $percakapan = Pesan::where('bk_id', $bk->id)
            ->whereNull('laporan_id')
            ->with(['siswa', 'bk'])
            ->latest()
            ->get()
            ->groupBy('siswa_id');

        $kontak = Siswa::orderBy('nama')->get();
        $modeBk = true;

        return view('siswa.pesan', compact('percakapan', 'kontak', 'modeBk'));
    }

    public function showBK($id)
    {
        $bk = Auth::guard('bk')->user();
        $lawanbicara = Siswa::findOrFail($id);

        $pesan = Pesan::where('siswa_id', $id)
            ->where('bk_id', $bk->id)
            ->whereNull('laporan_id')
            ->with(['siswa', 'bk'])
            ->orderBy('created_at', 'asc')
            ->get();

        Pesan::where('siswa_id', $id)
            ->where('bk_id', $bk->id)
            ->whereNull('laporan_id')
            ->where('pengirim', 'siswa')
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        $percakapan = Pesan::where('bk_id', $bk->id)
            ->whereNull('laporan_id')
            ->with(['siswa', 'bk'])
            ->latest()
            ->get()
            ->groupBy('siswa_id');

        $kontak = Siswa::orderBy('nama')->get();
        $modeBk = true;

        return view('siswa.pesan', compact('pesan', 'lawanbicara', 'percakapan', 'kontak', 'modeBk'));
    }

    public function kirim(Request $request, $id)
    {
        $request->validate([
            'isi' => 'required|string|max:1000',
        ], [
            'isi.required' => 'Pesan tidak boleh kosong.',
        ]);

        if ($request->routeIs('bk.pesan.kirim')) {
            $bk = Auth::guard('bk')->user();
            $siswa = Siswa::findOrFail($id);

            $data = [
                'siswa_id' => $siswa->id,
                'bk_id' => $bk->id,
                'pengirim' => 'bk',
                'isi' => $request->isi,
            ];

            $notifikasi = [
                'siswa_id' => $siswa->id,
                'tipe' => 'pesan',
                'judul' => 'Pesan baru dari ' . $bk->nama,
                'isi' => Str::limit($request->isi, 120),
            ];
        } else {
            $siswa = Auth::guard('siswa')->user();
            $bk = Bk::findOrFail($id);

            $data = [
                'siswa_id' => $siswa->id,
                'bk_id' => $bk->id,
                'pengirim' => 'siswa',
                'isi' => $request->isi,
            ];

            $notifikasi = [
                'bk_id' => $bk->id,
                'tipe' => 'pesan',
                'judul' => 'Pesan baru dari ' . $siswa->nama,
                'isi' => Str::limit($request->isi, 120),
            ];
        }

        Pesan::create($data);
        Notifikasi::create($notifikasi);

        return back()->with('sukses', 'Pesan terkirim.');
    }

    public function kirimLaporanSiswa(Request $request, $id)
    {
        $request->validate([
            'isi' => 'required|string|max:1000',
        ], [
            'isi.required' => 'Pesan tidak boleh kosong.',
        ]);

        $siswaId = Auth::guard('siswa')->id();
        $laporan = Laporan::where(function ($query) use ($siswaId) {
                $query->where('dibuat_oleh_siswa_id', $siswaId)
                    ->orWhere('siswa_id', $siswaId);
            })
            ->findOrFail($id);

        if (! $laporan->bk_id) {
            return back()->with('error', 'Laporan belum ditugaskan ke konselor BK.');
        }

        $anonim = $laporan->mode === 'anonim';

        Pesan::create([
            'siswa_id' => $anonim ? null : $siswaId,
            'bk_id' => $laporan->bk_id,
            'laporan_id' => $laporan->id,
            'pengirim' => $anonim ? 'anonim' : 'siswa',
            'isi' => $request->isi,
        ]);

        Notifikasi::create([
            'bk_id' => $laporan->bk_id,
            'tipe' => 'pesan',
            'judul' => 'Pesan baru pada laporan ' . $laporan->kode_kasus,
            'isi' => Str::limit($request->isi, 120),
        ]);

        return back()->with('sukses', 'Pesan terkirim.');
    }

    public function kirimLaporanBK(Request $request, $id)
    {
        $request->validate([
            'isi' => 'required|string|max:1000',
        ], [
            'isi.required' => 'Pesan tidak boleh kosong.',
        ]);

        $bk = Auth::guard('bk')->user();
        $laporan = Laporan::findOrFail($id);

        if (! $bk->isKonselor() || $laporan->bk_id !== $bk->id) {
            abort(403, 'Hanya konselor yang ditugaskan yang dapat mengirim pesan kepada pelapor.');
        }

        Pesan::create([
            'siswa_id' => $laporan->mode === 'anonim' ? null : $laporan->siswa_id,
            'bk_id' => $bk->id,
            'laporan_id' => $laporan->id,
            'pengirim' => 'bk',
            'isi' => $request->isi,
        ]);

        if ($laporan->dibuat_oleh_siswa_id) {
            Notifikasi::create([
                'siswa_id' => $laporan->dibuat_oleh_siswa_id,
                'tipe' => 'pesan',
                'judul' => 'Pesan baru pada laporan ' . $laporan->kode_kasus,
                'isi' => Str::limit($request->isi, 120),
            ]);
        }

        return back()->with('sukses', 'Pesan terkirim.');
    }
}
