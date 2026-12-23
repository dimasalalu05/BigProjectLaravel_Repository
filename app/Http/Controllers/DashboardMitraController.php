<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardMitraController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Mengambil data toko milik pengguna yang login
        $mitra = $user->mitra;

        // Jika belum menjadi Mitra, arahkan ke pendaftaran toko
        if (!$mitra) {
            return redirect()->route('mitra.register');
        }

        // Statistik paket dihitung khusus dari relasi milik Mitra login.
        $jumlahProduk = $mitra->products()->count();
        $jumlahBundle = $mitra->bundles()->count();

        return view('mitras.dashboard', compact(
            'mitra',
            'jumlahProduk',
            'jumlahBundle'
        ));
    }
}
