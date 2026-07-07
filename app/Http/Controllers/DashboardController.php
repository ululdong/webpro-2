<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function siswa()
    {
        $siswa = Auth::guard('siswa')->user();

        $semuaLaporan = Laporan::with(['bk', 'pelapor'])
            ->latest()
            ->take(8)
            ->get();

        $laporanSaya = Laporan::where(function ($query) use ($siswa) {
                $query->where('dibuat_oleh_siswa_id', $siswa->id)
                    ->orWhere('siswa_id', $siswa->id);
            })
            ->latest()
            ->take(4)
            ->get();

        $laporanSayaQuery = Laporan::where(function ($query) use ($siswa) {
            $query->where('dibuat_oleh_siswa_id', $siswa->id)
                ->orWhere('siswa_id', $siswa->id);
        });

        $totalLaporan    = Laporan::count();
        $dalamTinjauan   = Laporan::where('status', 'dalam-tinjauan')->count();
        $selesai         = Laporan::where('status', 'selesai')->count();
        $totalLaporanSaya = (clone $laporanSayaQuery)->count();

        return view('siswa.dashboard', compact(
            'semuaLaporan', 'laporanSaya', 'totalLaporan', 'dalamTinjauan', 'selesai', 'totalLaporanSaya'
        ));
    }
}
