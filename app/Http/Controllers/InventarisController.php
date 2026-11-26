<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventaris = Inventaris::latest()->get();

        return view('inventaris.index', compact('inventaris'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('inventaris.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Inventaris::create($request->validate([
            'kode_barang' => 'required|string|max:50|unique:inventaris,kode_barang',
            'nama_barang' => 'required|string|max:120',
            'merek' => 'nullable|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'kondisi_fisik' => 'required|in:baik,perlu_perbaikan,rusak',
            'lokasi_penempatan' => 'required|string|max:120',
        ]));

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = Inventaris::findOrFail($id);

        return view('inventaris.edit', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = Inventaris::findOrFail($id);

        return view('inventaris.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item = Inventaris::findOrFail($id);

        $item->update($request->validate([
            'kode_barang' => 'required|string|max:50|unique:inventaris,kode_barang,' . $item->id,
            'nama_barang' => 'required|string|max:120',
            'merek' => 'nullable|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'kondisi_fisik' => 'required|in:baik,perlu_perbaikan,rusak',
            'lokasi_penempatan' => 'required|string|max:120',
        ]));

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Inventaris::findOrFail($id);
        $item->delete();

        return redirect()->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }
}