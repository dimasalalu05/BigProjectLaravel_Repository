<?php

namespace App\Http\Controllers;

use App\Models\Mitra;
use App\Models\User;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    // Menampilkan semua mitra
    public function index()
    {
        $mitras = Mitra::with('user')
            ->latest()
            ->get();

        return view('mitras.index', compact('mitras'));
    }

    // Menampilkan form tambah mitra
    public function create()
    {
        $users = User::whereDoesntHave('mitra')->get();

        return view('mitras.create', compact('users'));
    }

    // Menyimpan mitra
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:mitras,user_id',
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('mitras', 'public');
        }

        Mitra::create($validated);

        return redirect()
            ->route('mitras.index')
            ->with('success', 'Mitra berhasil ditambahkan.');
    }

    // Menampilkan form edit mitra
    public function edit(Mitra $mitra)
    {
        $users = User::whereDoesntHave('mitra')
            ->orWhere('id', $mitra->user_id)
            ->get();

        return view('mitras.edit', compact('mitra', 'users'));
    }

    // Memperbarui mitra
    public function update(Request $request, Mitra $mitra)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:mitras,user_id,' . $mitra->id,
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('mitras', 'public');
        }

        $mitra->update($validated);

        return redirect()
            ->route('mitras.index')
            ->with('success', 'Mitra berhasil diperbarui.');
    }

    // Menghapus mitra
    public function destroy(Mitra $mitra)
    {
        $mitra->delete();

        return redirect()
            ->route('mitras.index')
            ->with('success', 'Mitra berhasil dihapus.');
    }
}
