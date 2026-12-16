<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MitraRegistrationController extends Controller
{
    /**
     * Menampilkan formulir pendaftaran mitra.
     */
    public function create(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $alreadyRegistered = $user->mitra()->exists();

        return view('mitra.register', compact('alreadyRegistered'));
    }

    /**
     * Menyimpan pendaftaran mitra.
     */
    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        // Mencegah satu akun mendaftar lebih dari sekali.
        if ($user->mitra()->exists()) {
            return redirect()
                ->route('mitra.register')
                ->with('error', 'Akun kamu sudah terdaftar sebagai mitra.');
        }

        // Validasi data pendaftaran.
        $validated = $request->validate([
            'nama_mitra' => ['required', 'string', 'max:255'],
            'alamat_mitra' => ['required', 'string'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
        ], [
            'nama_mitra.required' => 'Nama toko wajib diisi.',
            'alamat_mitra.required' => 'Alamat toko wajib diisi.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'nomor_telepon.max' => 'Nomor telepon maksimal 20 karakter.',
        ]);

        // Membuat profil mitra yang terhubung ke akun pengguna.
        $user->mitra()->create($validated);

        return redirect()
            ->route('mitra.register')
            ->with(
                'success',
                'Pendaftaran mitra berhasil! Akun kamu sekarang sudah terdaftar sebagai mitra.'
            );
    }
}
