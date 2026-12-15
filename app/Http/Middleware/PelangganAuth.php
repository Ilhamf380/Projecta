<?php

namespace App\Http\Middleware;

use App\Models\Pelanggan;
use Closure;
use Illuminate\Http\Request;

class PelangganAuth
{
    public function handle(Request $request, Closure $next)
    {
        $id = session('pelanggan_id');
        if (!$id || !Pelanggan::whereKey($id)->exists()) {
            session()->forget(['pelanggan_id', 'nama']);

            return redirect()->route('pelanggan.masuk.form')
                ->with('error', 'Silakan masuk sebagai pelanggan terlebih dahulu.');
        }

        return $next($request);
    }
}
