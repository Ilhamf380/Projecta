<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class MasukController extends Controller
{
    private const BATAS_PERCOBAAN = 3;
    private const DETIK_TUNGGU = 60;

    public function formPelanggan()
    {
        if (session('pelanggan_id')) {
            return redirect()->route('pelanggan.beranda');
        }

        return view('auth.masuk', ['role' => 'pelanggan']);
    }

    public function prosesPelanggan(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $key = 'pelanggan|' . Str::lower($data['email']) . '|' . $request->ip();
        $keyKunci = $key . '|kunci';

        if (RateLimiter::tooManyAttempts($keyKunci, 1)) {
            $detik = RateLimiter::availableIn($keyKunci);

            return back()->withErrors(['email' => "Terlalu banyak percobaan gagal. Coba lagi dalam {$detik} detik."])->onlyInput('email');
        }

        $pelanggan = Pelanggan::where('email', $data['email'])->first();
        if ($pelanggan && Hash::check($data['password'], $pelanggan->password)) {
            RateLimiter::clear($key);
            RateLimiter::clear($keyKunci);
            $request->session()->regenerate();
            session()->forget('admin_id');
            session([
                'pelanggan_id' => $pelanggan->id,
                'nama' => $pelanggan->nama_lengkap,
            ]);

            return redirect()->route('pelanggan.beranda')->with('sukses', 'Selamat datang, ' . $pelanggan->nama_lengkap . '.');
        }

        $percobaan = RateLimiter::hit($key, self::DETIK_TUNGGU);
        if ($percobaan >= self::BATAS_PERCOBAAN) {
            RateLimiter::hit($keyKunci, self::DETIK_TUNGGU);
            RateLimiter::clear($key);

            return back()->withErrors(['email' => 'Terlalu banyak percobaan gagal. Coba lagi dalam ' . self::DETIK_TUNGGU . ' detik.'])->onlyInput('email');
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
    }

    public function formAdmin()
    {
        if (session('admin_id')) {
            return redirect()->route('admin.beranda');
        }

        return view('auth.masuk', ['role' => 'admin']);
    }

    public function prosesAdmin(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email kantor wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $key = 'admin|' . Str::lower($data['email']) . '|' . $request->ip();
        $keyKunci = $key . '|kunci';

        if (RateLimiter::tooManyAttempts($keyKunci, 1)) {
            $detik = RateLimiter::availableIn($keyKunci);

            return back()->withErrors(['email' => "Terlalu banyak percobaan gagal. Coba lagi dalam {$detik} detik."])->onlyInput('email');
        }

        $admin = Admin::where('email', $data['email'])->first();
        if ($admin && Hash::check($data['password'], $admin->password)) {
            if (!$admin->sudahTerverifikasi()) {
                return back()->withErrors([
                    'email' => 'Akun admin Anda masih menunggu verifikasi perusahaan.',
                ])->onlyInput('email');
            }

            RateLimiter::clear($key);
            RateLimiter::clear($keyKunci);
            $request->session()->regenerate();
            session()->forget('pelanggan_id');
            session([
                'admin_id' => $admin->id,
                'nama_admin' => $admin->nama_lengkap,
            ]);

            return redirect()->route('admin.beranda')->with('sukses', 'Selamat datang, ' . $admin->nama_lengkap . '.');
        }

        $percobaan = RateLimiter::hit($key, self::DETIK_TUNGGU);
        if ($percobaan >= self::BATAS_PERCOBAAN) {
            RateLimiter::hit($keyKunci, self::DETIK_TUNGGU);
            RateLimiter::clear($key);

            return back()->withErrors(['email' => 'Terlalu banyak percobaan gagal. Coba lagi dalam ' . self::DETIK_TUNGGU . ' detik.'])->onlyInput('email');
        }

        return back()->withErrors(['email' => 'Email kantor atau kata sandi salah.'])->onlyInput('email');
    }

    public function keluar(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pilih.peran')->with('sukses', 'Anda telah keluar dari sistem.');
    }
}
