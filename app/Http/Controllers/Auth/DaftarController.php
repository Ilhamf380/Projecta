<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DaftarController extends Controller
{
    public function formPelanggan()
    {
        if (session('pelanggan_id')) {
            return redirect()->route('pelanggan.beranda');
        }

        return view('auth.daftar-pelanggan');
    }

    public function simpanPelanggan(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'no_whatsapp' => ['required', 'regex:/^[0-9+]{8,20}$/'],
            'email' => 'required|email|max:100|unique:pelanggan,email',
            'password' => 'required|string|min:8|confirmed',
            'setuju' => 'accepted',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Nomor WhatsApp hanya boleh angka (8-20 digit).',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
            'setuju.accepted' => 'Anda harus menyetujui Syarat & Ketentuan dan Kebijakan Privasi.',
        ]);

        Pelanggan::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'no_whatsapp' => $data['no_whatsapp'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('pelanggan.masuk.form')
            ->with('sukses', 'Akun pelanggan berhasil dibuat. Silakan masuk.');
    }

    public function formAdmin()
    {
        if (session('admin_id')) {
            return redirect()->route('admin.beranda');
        }

        return view('auth.daftar-admin');
    }

    public function simpanAdmin(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:admin,email',
            'id_perusahaan' => 'required|string|max:50',
            'no_whatsapp' => ['required', 'regex:/^[0-9+]{8,20}$/'],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email kantor wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email kantor sudah terdaftar. Silakan masuk.',
            'id_perusahaan.required' => 'ID perusahaan wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.regex' => 'Nomor WhatsApp hanya boleh angka (8-20 digit).',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        Admin::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'email' => $data['email'],
            'id_perusahaan' => $data['id_perusahaan'],
            'no_whatsapp' => $data['no_whatsapp'],
            'password' => Hash::make($data['password']),
            'status_verifikasi' => Admin::MENUNGGU,
        ]);

        return redirect()->route('admin.masuk.form')
            ->with('sukses', 'Pengajuan akun admin berhasil dikirim. Akun dapat digunakan setelah diverifikasi oleh perusahaan.');
    }
}
