<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MitraRegistrationController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        if ($user->mitra) {
            return redirect()->route('home')
                ->with('success', 'Kamu sudah terdaftar sebagai Mitra.');
        }

        return view('mitras.register');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->mitra) {
            return redirect()->route('home')
                ->with('success', 'Kamu sudah terdaftar sebagai Mitra.');
        }

        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('foto-mitra', 'public');
        }

        $validated['user_id'] = $user->id;

        Mitra::create($validated);

        return redirect()->route('home')
            ->with('success', 'Pendaftaran toko Mitra berhasil!');
    }
}
