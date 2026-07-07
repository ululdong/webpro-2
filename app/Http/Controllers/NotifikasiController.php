<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $akun = Auth::guard('siswa')->user();
        $modeBk = false;

        $notifikasi = $akun->notifikasi()
            ->with('thread')
            ->with('thread')
            ->latest('updated_at')
            ->get();

        $belumDibaca = $notifikasi->whereNull('dibaca_pada')->count();

        return view('siswa.notifikasi', compact('notifikasi', 'belumDibaca', 'modeBk'));
    }

    public function indexBK()
    {
        $akun = Auth::guard('bk')->user();
        $modeBk = true;

        $notifikasi = $akun->notifikasi()
            ->with('thread')
            ->latest('updated_at')
            ->get();

        $belumDibaca = $notifikasi->whereNull('dibaca_pada')->count();

        return view('siswa.notifikasi', compact('notifikasi', 'belumDibaca', 'modeBk'));
    }

    public function tandaiBaca($id)
    {
        $this->queryUntukAkunAktif()
            ->where('id', $id)
            ->update(['dibaca_pada' => now()]);

        return back();
    }

    public function bacaSemua()
    {
        $this->queryUntukAkunAktif()
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        return back()->with('sukses', 'Semua notifikasi telah ditandai dibaca.');
    }

    private function queryUntukAkunAktif()
    {
        if (request()->routeIs('bk.notifikasi.*')) {
            return Notifikasi::where('bk_id', Auth::guard('bk')->id());
        }

        return Notifikasi::where('siswa_id', Auth::guard('siswa')->id());
    }
}
