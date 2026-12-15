<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;

class AdminAuth
{
    public function handle(Request $request, Closure $next)
    {
        $id = session('admin_id');
        $admin = $id ? Admin::find($id) : null;

        if (!$admin || !$admin->sudahTerverifikasi()) {
            session()->forget(['admin_id', 'nama_admin']);

            return redirect()->route('admin.masuk.form')
                ->with('error', 'Halaman ini khusus admin yang sudah diverifikasi. Silakan masuk.');
        }

        return $next($request);
    }
}
