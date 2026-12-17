<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MitraRegistrationController extends Controller
{
    // Menampilkan form pendaftaran Mitra
    public function create()
    {
        $user = Auth::user();

        // Memeriksa apakah pengguna sudah terdaftar sebagai Mitra
        if ($user->mitra) {
            return redirect()->route('home')
                ->with('success', 'Kamu sudah terdaftar sebagai Mitra.');
        }

        return view('mitras.register');
    }

    // Menyimpan data pendaftaran Mitra
    public function store(Request $request)
    {
        $user = Auth::user();

        // Mencegah pengguna mendaftar sebagai Mitra lebih dari satu kali
        if ($user->mitra) {
            return redirect()->route('home')
                ->with('success', 'Kamu sudah terdaftar sebagai Mitra.');
        }

        // Memeriksa data yang diisi pada form
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Menyimpan foto toko jika pengguna mengunggah foto
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('foto-mitra', 'public');
        }

        // Menghubungkan data toko dengan akun yang sedang login
        $validated['user_id'] = $user->id;

        Mitra::create($validated);

        return redirect()->route('home')
            ->with('success', 'Pendaftaran toko Mitra berhasil!');
    }
}
