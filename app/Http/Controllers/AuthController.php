<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
            'no_hp' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        $anggota = Anggota::where('no_ktp', $validated['nik'])
            ->where('apakah_masih_aktif', 1)
            ->where('apakah_bukan_anggota', 0)
            ->first();

        if (!$anggota) {
            return back()
                ->withInput($request->only('nik', 'no_hp'))
                ->withErrors([
                    'nik' => 'NIK tidak ditemukan sebagai anggota aktif.',
                ]);
        }

        if (Pengguna::where('userid', $validated['nik'])->exists()) {
            return back()
                ->withInput($request->only('nik', 'no_hp'))
                ->withErrors([
                    'nik' => 'Akun dengan NIK ini sudah terdaftar.',
                ]);
        }

        Pengguna::create([
            'userid' => $validated['nik'],
            'password' => Hash::make($validated['password']),
            'aktif' => 1,
            'apakah_administrator' => 0,
            'aktif_edebit' => 1,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'userid' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $pengguna = Pengguna::where('userid', $credentials['userid'])
            ->where('aktif', 1)
            ->first();

        if (
            !$pengguna ||
            !Hash::check($credentials['password'], $pengguna->password)
        ) {
            return back()
                ->withErrors([
                    'userid' => 'Username/NIK atau password salah.',
                ])
                ->onlyInput('userid');
        }

        Auth::guard('web')->login($pengguna);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}