<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\CatatanKasus;
use App\Models\Bk;
use App\Models\Notifikasi;
use App\Models\Pesan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BKController extends Controller
{
    public function index()
    {
        $bk = Auth::guard('bk')->user();
        $isAdmin = $bk->isAdmin();

        if ($isAdmin) {
            $kasusDitugaskan = Laporan::with(['pelapor', 'bk'])
                ->whereNull('bk_id')
                ->latest()
                ->get();

            $totalDitugaskan = Laporan::whereNull('bk_id')->count();
            $prioritasTinggi = Laporan::whereNull('bk_id')->where('prioritas', 'Tinggi')->count();
            $selesaiBulanIni = Laporan::whereNotNull('bk_id')->count();

            // hitung pesan belum dibaca per laporan (pengirim dari siswa/anonim)
            $unread = Pesan::whereIn('laporan_id', $kasusDitugaskan->pluck('id')->filter()->values())
                ->whereIn('pengirim', ['siswa', 'anonim'])
                ->whereNull('dibaca_pada')
                ->selectRaw('laporan_id, count(*) as cnt')
                ->groupBy('laporan_id')
                ->pluck('cnt', 'laporan_id')
                ->toArray();

            return view('bk.dashboard', compact(
                'kasusDitugaskan', 'totalDitugaskan', 'prioritasTinggi', 'selesaiBulanIni', 'isAdmin', 'unread'
            ));
        }

        $kasusDitugaskan = Laporan::where('bk_id', $bk->id)
            ->whereNotIn('status', ['selesai'])
            ->latest()->get();

        $totalDitugaskan  = Laporan::where('bk_id', $bk->id)->count();
        $prioritasTinggi  = Laporan::where('bk_id', $bk->id)->where('prioritas', 'Tinggi')->count();
        $selesaiBulanIni  = Laporan::where('bk_id', $bk->id)
            ->where('status', 'selesai')
            ->whereMonth('updated_at', now()->month)->count();

        // hitung pesan belum dibaca untuk kasus yang ditugaskan ke konselor ini
        $unread = Pesan::whereIn('laporan_id', $kasusDitugaskan->pluck('id')->filter()->values())
            ->whereIn('pengirim', ['siswa', 'anonim'])
            ->whereNull('dibaca_pada')
            ->selectRaw('laporan_id, count(*) as cnt')
            ->groupBy('laporan_id')
            ->pluck('cnt', 'laporan_id')
            ->toArray();

        return view('bk.dashboard', compact(
            'kasusDitugaskan', 'totalDitugaskan', 'prioritasTinggi', 'selesaiBulanIni', 'isAdmin', 'unread'
        ));
    }

    public function createBk()
    {
        $faculties = DB::table('fakultas')
            ->whereNotIn('nama', ['Umum', 'Lainnya'])
            ->orderBy('nama')
            ->pluck('nama');

        if ($faculties->isEmpty()) {
            $faculties = collect(['Teknik', 'Sains & Ilmu', 'Bisnis', 'Hukum', 'Kedokteran', 'Pendidikan']);
        }

        return view('bk.create', compact('faculties'));
    }

    public function storeBk(Request $request)
    {
        $akun = Auth::guard('bk')->user();

        if (! $akun->isAdmin()) {
            abort(403, 'Hanya admin BK yang dapat membuat akun BK baru.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:50|unique:bk,nip',
            'email' => 'required|email|unique:bk,email',
            'telepon' => 'nullable|string|max:20',
            'jabatan' => 'required|string|in:Konselor BK,ADMIN',
            'fakultas' => 'nullable|string|max:100',
            'password' => 'required|min:8|confirmed',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah digunakan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        Bk::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'jabatan' => $request->jabatan === 'Konselor BK' ? 'Konselor BK' : 'ADMIN',
            'fakultas' => $request->fakultas,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('bk.laporan')
            ->with('sukses', 'Akun BK baru berhasil dibuat.');
    }

    public function semuaLaporan(Request $request)
    {
        $akun = Auth::guard('bk')->user();
        $isAdmin = $akun->isAdmin();
        $query = Laporan::with(['pelapor', 'bk'])->latest();

        if (! $isAdmin) {
            $query->where('bk_id', $akun->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }
        if ($request->filled('cari')) {
            $query->where(function($q) use ($request) {
                $q->where('judul', 'like', '%'.$request->cari.'%')
                  ->orWhere('kode_kasus', 'like', '%'.$request->cari.'%');
            });
        }

        $laporan   = $query->paginate(10);
        $konselor  = Bk::konselor()->orderBy('fakultas')->orderBy('nama')->get();

        // pesan belum dibaca per laporan (pengirim siswa/anonim)
        $unread = Pesan::whereIn('laporan_id', collect($laporan->pluck('id'))->filter()->values())
            ->whereIn('pengirim', ['siswa', 'anonim'])
            ->whereNull('dibaca_pada')
            ->selectRaw('laporan_id, count(*) as cnt')
            ->groupBy('laporan_id')
            ->pluck('cnt', 'laporan_id')
            ->toArray();

        return view('bk.laporan', compact('laporan', 'konselor', 'isAdmin', 'unread'));
    }

    public function detail($id)
    {
        $akun = Auth::guard('bk')->user();
        $laporan  = Laporan::with(['pelapor', 'bk', 'catatan.konselor', 'file', 'pesan.bk', 'pesan.siswa'])->findOrFail($id);
        $isAdmin = $akun->isAdmin();

        if (! $isAdmin && $laporan->bk_id !== $akun->id) {
            abort(403, 'Konselor hanya dapat mengurusi kasus yang ditugaskan kepadanya.');
        }

        $konselor = Bk::konselor()->orderBy('fakultas')->orderBy('nama')->get();

        Pesan::where('laporan_id', $laporan->id)
            ->whereIn('pengirim', ['siswa', 'anonim'])
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        $pesanKasus = $laporan->pesan()
            ->with(['bk', 'siswa'])
            ->orderBy('created_at')
            ->get();

        return view('bk.detail', compact('laporan', 'konselor', 'isAdmin', 'pesanKasus'));
    }

    public function masterData()
    {
        $akun = Auth::guard('bk')->user();

        if (! $akun->isAdmin()) {
            abort(403, 'Hanya super admin BK yang dapat mengelola master data.');
        }

        $categories = DB::table('kategori_laporan')->orderBy('nama')->get();
        $faculties = DB::table('fakultas')->orderBy('nama')->get();

        return view('bk.master-data', compact('categories', 'faculties'));
    }

    public function storeKategori(Request $request)
    {
        $akun = Auth::guard('bk')->user();

        if (! $akun->isAdmin()) {
            abort(403, 'Hanya super admin BK yang dapat menambah kategori.');
        }

        $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_laporan,nama',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Kategori sudah ada.',
        ]);

        DB::table('kategori_laporan')->insert(['nama' => $request->nama]);

        return back()->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function destroyKategori($id)
    {
        $akun = Auth::guard('bk')->user();

        if (! $akun->isAdmin()) {
            abort(403, 'Hanya super admin BK yang dapat menghapus kategori.');
        }

        DB::table('kategori_laporan')->where('id', $id)->delete();

        return back()->with('sukses', 'Kategori berhasil dihapus.');
    }

    public function storeFakultas(Request $request)
    {
        $akun = Auth::guard('bk')->user();

        if (! $akun->isAdmin()) {
            abort(403, 'Hanya super admin BK yang dapat menambah fakultas.');
        }

        $request->validate([
            'nama' => 'required|string|max:255|unique:fakultas,nama',
        ], [
            'nama.required' => 'Nama fakultas wajib diisi.',
            'nama.unique' => 'Fakultas sudah ada.',
        ]);

        DB::table('fakultas')->insert(['nama' => $request->nama]);

        return back()->with('sukses', 'Fakultas berhasil ditambahkan.');
    }

    public function destroyFakultas($id)
    {
        $akun = Auth::guard('bk')->user();

        if (! $akun->isAdmin()) {
            abort(403, 'Hanya super admin BK yang dapat menghapus fakultas.');
        }

        DB::table('fakultas')->where('id', $id)->delete();

        return back()->with('sukses', 'Fakultas berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        $akun = Auth::guard('bk')->user();
        $laporan = Laporan::findOrFail($id);

        if (! $akun->isKonselor() || $laporan->bk_id !== $akun->id) {
            abort(403, 'Hanya konselor yang ditugaskan yang dapat memperbarui status kasus.');
        }

        $validated = $request->validate([
            'status' => 'required|in:dikirim,investigasi,tindakan-diambil,selesai,tertunda',
            'isi_catatan' => 'nullable|string',
        ]);

        $oldStatus = $laporan->status;
        $laporan->update(['status' => $validated['status']]);

        // Jika ada catatan teks dari form, simpan sebagai CatatanKasus (terpisah dari catatan status)
        if (! empty($validated['isi_catatan'])) {
            CatatanKasus::create([
                'laporan_id' => $laporan->id,
                'bk_id' => Auth::guard('bk')->id(),
                'isi_catatan' => $validated['isi_catatan'],
            ]);
        }

        // Kirim notifikasi ke pelapor jika ada akun pembuatnya
        if ($laporan->dibuat_oleh_siswa_id) {
            Notifikasi::create([
                'siswa_id' => $laporan->dibuat_oleh_siswa_id,
                'tipe' => 'pembaruan',
                'judul' => 'Status laporan ' . $laporan->kode_kasus . ' diperbarui',
                'isi' => 'Status laporan Anda berubah menjadi: ' . $laporan->getLabelStatusAttribute(),
            ]);
        }

        return back()->with('sukses', 'Status laporan dan catatan berhasil diperbarui.');
    }

    public function tambahCatatan(Request $request, $id)
    {
        $akun = Auth::guard('bk')->user();
        $laporan = Laporan::findOrFail($id);

        if (! $akun->isKonselor() || $laporan->bk_id !== $akun->id) {
            abort(403, 'Hanya konselor yang ditugaskan yang dapat menambahkan catatan kasus.');
        }

        $request->validate(['isi_catatan' => 'required|string']);

        CatatanKasus::create([
            'laporan_id'  => $id,
            'bk_id' => Auth::guard('bk')->id(),
            'isi_catatan' => $request->isi_catatan,
        ]);

        return back()->with('sukses', 'Catatan berhasil ditambahkan.');
    }

    public function tugaskanKonselor(Request $request, $id)
    {
        $akun = Auth::guard('bk')->user();

        if (! $akun->isAdmin()) {
            abort(403, 'Hanya admin BK yang dapat menentukan konselor untuk laporan.');
        }

        $request->validate([
            'bk_id' => [
                'required',
                Rule::exists('bk', 'id')
                    ->where(fn ($query) => $query->whereRaw("coalesce(upper(jabatan), '') not like '%ADMIN%' AND coalesce(upper(jabatan), '') not like '%KOORDINATOR%'") ),
            ],
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update(['bk_id' => $request->bk_id]);

        Notifikasi::create([
            'bk_id' => $request->bk_id,
            'tipe' => 'pembaruan',
            'judul' => 'Penugasan kasus baru',
            'isi' => 'Anda ditugaskan menangani laporan ' . $laporan->kode_kasus . '.',
        ]);

        return back()->with('sukses', 'Konselor berhasil ditugaskan.');
    }
}
