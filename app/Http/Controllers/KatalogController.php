<?php

namespace App\Http\Controllers;

use App\Models\AlatBerat;

class KatalogController extends Controller
{
    public function index()
    {
        $alat = AlatBerat::orderBy('id')->get();

        return view('pelanggan.beranda', compact('alat'));
    }
}
