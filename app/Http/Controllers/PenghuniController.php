<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    public function index()
    {
        $penghunis = Penghuni::latest()->get();
        return view('penghuni.index', compact('penghunis'));
    }

    public function create()
    {
        return view('penghuni.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_ktp' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:30',
            'kontak_darurat' => 'required|string|max:30',
            'hubungan_kontak_darurat' => 'required|string|max:100',
        ]);

        Penghuni::create($validated);

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penghuni = Penghuni::findOrFail($id);
        return view('penghuni.edit', compact('penghuni'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_ktp' => 'required|string|max:50',
            'pekerjaan' => 'required|string|max:100',
            'no_hp' => 'required|string|max:30',
            'kontak_darurat' => 'required|string|max:30',
            'hubungan_kontak_darurat' => 'required|string|max:100',
        ]);

        $penghuni = Penghuni::findOrFail($id);
        $penghuni->update($validated);

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $penghuni = Penghuni::findOrFail($id);
        $penghuni->delete();

        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil dihapus.');
    }
}