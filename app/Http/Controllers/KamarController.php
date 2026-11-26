<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::latest()->get();
        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:50|unique:kamars,nomor_kamar',
            'tipe_kamar' => 'required|string|max:100',
            'harga_bulanan' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:tersedia,terisi,perbaikan',
        ]);

        Kamar::create($validated);

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar)
    {
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:50|unique:kamars,nomor_kamar,' . $kamar->id,
            'tipe_kamar' => 'required|string|max:100',
            'harga_bulanan' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string',
            'status' => 'required|in:tersedia,terisi,perbaikan',
        ]);

        $kamar->update($validated);

        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar)
    {
        $kamar->delete();
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil dihapus.');
    }
}