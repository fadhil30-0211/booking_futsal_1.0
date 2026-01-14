<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LapanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lapangan = Lapangan::all();
        return view('lapangan.index', compact('lapangan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('lapangan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validasi = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'tipe' => 'required|string',
            'harga_per_jam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:tersedia,maintenance'
        ], [
            'required' => ':attribute wajib diisi!',
            'numeric' => ':attribute harus berupa angka!',
            'image' => 'File harus berupa gambar!',
            'mimes' => 'Format gambar harus jpeg, png, atau jpg!',
            'max' => 'Ukuran file maksimal 2MB!'
        ]);

        if ($request->hasFile('foto')) {
            $validasi['foto'] = $request->file('foto')->store('lapangan', 'public');
        }

        Lapangan::create($validasi);

        return redirect()->route('lapangan.index')
            ->with('success', 'Lapangan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Lapangan $lapangan)
    {
        return view('lapangan.show', compact('lapangan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lapangan $lapangan)
    {
        return view('lapangan.edit', compact('lapangan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lapangan $lapangan)
    {
        $validasi = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'tipe' => 'required|string',
            'harga_per_jam' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:tersedia,maintenance'
        ]);

        if ($request->hasFile('foto')) {
            if ($lapangan->foto) {
                Storage::disk('public')->delete($lapangan->foto);
            }
            $validasi['foto'] = $request->file('foto')->store('lapangan', 'public');
        }

        $lapangan->update($validasi);

        return redirect()->route('lapangan.index')
            ->with('success', 'Lapangan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lapangan $lapangan)
    {
        if ($lapangan->foto) {
            Storage::disk('public')->delete($lapangan->foto);
        }

        $lapangan->delete();

        return redirect()->route('lapangan.index')
            ->with('success', 'Lapangan berhasil dihapus!');
    }
}
