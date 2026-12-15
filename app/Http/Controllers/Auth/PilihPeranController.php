<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class PilihPeranController extends Controller
{
    public function index()
    {
        if (session('pelanggan_id')) {
            return redirect()->route('pelanggan.beranda');
        }
        if (session('admin_id')) {
            return redirect()->route('admin.beranda');
        }

        return view('auth.pilih-peran');
    }
}
