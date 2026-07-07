<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function index()
    {
        $modeBk = request()->routeIs('bk.*');
        $user = $modeBk ? Auth::guard('bk')->user() : Auth::guard('siswa')->user();

        return view('siswa.profil', compact('user', 'modeBk'));
    }

    public function update(Request $request)
    {
        $modeBk = $request->routeIs('bk.*') || (Auth::guard('bk')->check() && ! Auth::guard('siswa')->check());
        $guard = $modeBk ? 'bk' : 'siswa';
        $table = $modeBk ? 'bk' : 'siswa';
        $user = Auth::guard($guard)->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'nullable|string|max:255',
            'nama' => 'nullable|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique($table, 'email')->ignore($user->id),
            ],
            'telepon' => 'nullable|string|max:20',
            'fakultas' => 'nullable|string|max:100',
            'nim' => $modeBk ? 'prohibited' : 'nullable|string|max:50',
            'nip' => $modeBk ? 'nullable|string|max:50' : 'prohibited',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nim.prohibited' => 'NIM tidak digunakan untuk akun BK.',
            'nip.prohibited' => 'NIP tidak digunakan untuk akun siswa.',
        ]);

        $data = [
            'email' => $request->email,
            'telepon' => $request->telepon,
            'fakultas' => $request->fakultas,
        ];

        if ($request->email !== $user->email) {
            $data['email_verified_at'] = null;
        }

        $nama = $request->input('name', $request->input('nama'));
        if ($nama !== null) {
            $data['nama'] = $nama;
        }

        if ($modeBk) {
            $data['nip'] = $request->nip;
        } else {
            $data['nim'] = $request->nim;
        }

        DB::table($table)->where('id', $user->id)->update($data);

        return redirect()->route($modeBk ? 'bk.profil.index' : 'profil.index')->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $modeBk = $request->routeIs('bk.*') || (Auth::guard('bk')->check() && ! Auth::guard('siswa')->check());
        $guard = $modeBk ? 'bk' : 'siswa';
        $table = $modeBk ? 'bk' : 'siswa';
        $user = Auth::guard($guard)->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi lama tidak sesuai.']);
        }

        DB::table($table)->where('id', $user->id)->update(['password' => Hash::make($request->password)]);

        return redirect()->route($modeBk ? 'bk.profil.index' : 'profil.index')->with('sukses', 'Kata sandi berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $modeBk = $request->routeIs('bk.*');
        $guard = $modeBk ? 'bk' : 'siswa';
        $table = $modeBk ? 'bk' : 'siswa';
        $user = Auth::guard($guard)->user();

        $request->validate(['password' => 'required'], [
            'password.required' => 'Kata sandi wajib diisi untuk menghapus akun.',
        ]);

        if (! $user) {
            return redirect()->route('login');
        }

        if (! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi yang Anda masukkan salah.']);
        }

        $deleted = DB::table($table)->where('id', $user->id)->delete();

        if (! $deleted) {
            return back()->withErrors(['password' => 'Gagal menghapus akun. Silakan coba lagi.']);
        }

        Auth::guard('web')->logout();
        Auth::guard('siswa')->logout();
        Auth::guard('bk')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('sukses', 'Akun berhasil dihapus.');
    }
}
