<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LupaSandiController extends Controller
{
    private const MENIT_KEDALUWARSA = 60;

    public function form(Request $request)
    {
        $role = $request->routeIs('admin.*') ? 'admin' : 'pelanggan';

        return view('auth.lupa-sandi', ['role' => $role]);
    }

    public function kirim(Request $request)
    {
        $role = $request->routeIs('admin.*') ? 'admin' : 'pelanggan';

        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => $role === 'admin' ? 'Email kantor wajib diisi.' : 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = $request->input('email');
        $akun = $role === 'admin'
            ? Admin::where('email', $email)->first()
            : Pelanggan::where('email', $email)->first();

        if (!$akun) {
            $pesan = $role === 'admin'
                ? 'Email kantor tersebut tidak terdaftar sebagai akun admin.'
                : 'Email tersebut tidak terdaftar sebagai akun pelanggan.';

            return back()->withErrors(['email' => $pesan])->onlyInput('email');
        }

        $token = Str::random(64);
        DB::table('reset_sandi')->where('email', $email)->where('role', $role)->delete();
        DB::table('reset_sandi')->insert([
            'email' => $email,
            'role' => $role,
            'token_hash' => hash('sha256', $token),
            'created_at' => now(),
        ]);

        $tautan = route('reset.form', [
            'token' => $token,
            'role' => $role,
            'email' => $email,
        ]);

        return back()
            ->with('sukses', 'Tautan Pemulihan berhasil dibuat. Tautan berlaku selama 60 menit.')
            ->with('tautan_reset', $tautan)
            ->with('email_terkirim', $email);
    }

    public function formReset(Request $request, string $token)
    {
        [$role, $email, $catatan] = $this->periksaToken($token, $request->query('role', 'pelanggan'), $request->query('email'));

        if ($catatan) {
            return redirect()->route($role . '.lupa.form')->with('error', $catatan);
        }

        return view('auth.reset-sandi', compact('token', 'role', 'email'));
    }

    public function reset(Request $request, string $token)
    {
        $role = $request->input('role', $request->query('role', 'pelanggan'));
        $email = $request->input('email', $request->query('email'));

        [$role, $email, $catatan] = $this->periksaToken($token, (string) $role, (string) $email);
        if ($catatan) {
            return redirect()->route($role . '.lupa.form')->with('error', $catatan);
        }

        $data = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        if ($role === 'admin') {
            $akun = Admin::where('email', $email)->firstOrFail();
        } else {
            $akun = Pelanggan::where('email', $email)->firstOrFail();
        }

        $akun->update(['password' => Hash::make($data['password'])]);
        DB::table('reset_sandi')->where('email', $email)->where('role', $role)->delete();

        return redirect()->route($role . '.masuk.form')
            ->with('sukses', 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.');
    }

    /**
     * @return array{0:string,1:string,2:?string} [role, email, catatan error]
     */
    private function periksaToken(string $token, string $role, string $email): array
    {
        $role = in_array($role, ['pelanggan', 'admin'], true) ? $role : 'pelanggan';

        $baris = DB::table('reset_sandi')
            ->where('email', $email)
            ->where('role', $role)
            ->where('token_hash', hash('sha256', $token))
            ->first();

        if (!$baris) {
            return [$role, $email, 'Tautan pemulihan tidak valid atau sudah pernah digunakan.'];
        }

        if (now()->diffInMinutes($baris->created_at, true) > self::MENIT_KEDALUWARSA) {
            DB::table('reset_sandi')->where('id', $baris->id)->delete();

            return [$role, $email, 'Tautan pemulihan sudah kedaluwarsa. Silakan minta tautan baru.'];
        }

        return [$role, $email, null];
    }
}
