<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Verified;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // ── Halaman login siswa ──────────────────────────
    public function formLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $kredensial = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        if (Auth::guard('siswa')->attempt($kredensial)) {
            $request->session()->regenerate();
            $siswa = Auth::guard('siswa')->user();
            Auth::guard('web')->login($siswa);

            return redirect()->route('dashboard')
                ->with('sukses', 'Selamat datang, ' . $siswa->nama . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->withInput($request->only('email'));
    }

    public function formBkLogin()
    {
        return view('auth.bk-login');
    }

    public function bkLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $kredensial = $request->only('email', 'password');

        if (Auth::guard('bk')->attempt($kredensial)) {
            $request->session()->regenerate();
            $bk = Auth::guard('bk')->user();

            return redirect()->route('bk.dashboard')
                ->with('sukses', 'Selamat datang, ' . $bk->nama . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi BK salah.',
        ])->withInput($request->only('email'));
    }

    // ── Halaman register siswa ───────────────────────
    public function formRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required_without:name|string|max:255',
            'name'     => 'nullable|string|max:255',
            'nim'      => 'nullable|string|max:50',
            'email'    => 'required|email|unique:siswa,email',
            'telepon'  => 'nullable|string|max:20',
            'fakultas' => 'nullable|string|max:100',
            'password' => 'required|min:8|confirmed',
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $siswa = Siswa::create([
            'nama'     => $request->nama ?? $request->name,
            'nim'      => $request->nim,
            'email'    => $request->email,
            'telepon'  => $request->telepon,
            'fakultas' => $request->fakultas,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('siswa')->login($siswa);
        Auth::guard('web')->login($siswa);

        return redirect()->route('dashboard')
            ->with('sukses', 'Akun berhasil dibuat. Selamat datang, ' . $siswa->nama . '!');
    }

    // ── Logout ───────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('siswa')->logout();
        Auth::guard('bk')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('beranda')
            ->with('sukses', 'Anda telah berhasil keluar.');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::broker('siswa')->sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('sukses', 'Tautan reset kata sandi telah dikirim ke email Anda.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $status = Password::broker('siswa')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('sukses', 'Kata sandi berhasil diperbarui. Silakan masuk kembali.')
            : back()->withErrors(['email' => __($status)]);
    }

    public function showVerifyEmail()
    {
        return view('auth.verify-email');
    }

    public function verify(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (! $user instanceof MustVerifyEmail) {
            abort(403);
        }

        if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('dashboard')->with('sukses', 'Email sudah terverifikasi.');
        }

        $user->markEmailAsVerified();
        event(new Verified($user));

        return redirect(RouteServiceProvider::HOME . '?verified=1');
    }

    public function showConfirmPasswordForm()
    {
        return view('auth.confirm-password');
    }

    public function confirmPassword(Request $request)
    {
        $user = Auth::user();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Kata sandi yang Anda masukkan salah.']);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(RouteServiceProvider::HOME);
    }
}
