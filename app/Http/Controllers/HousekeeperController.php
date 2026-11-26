<?php

namespace App\Http\Controllers;

use App\Models\Housekeeper;
use Illuminate\Http\Request;

class HousekeeperController extends Controller
{
    public function index()
    {
        $housekeepers = Housekeeper::latest()->get();
        return view('housekeeper.index', compact('housekeepers'));
    }

    public function create()
    {
        return view('housekeeper.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'no_hp' => 'required|string|max:25',
            'area_penanganan' => 'required|string|max:120',
            'tugas_kebersihan_harian' => 'required|string',
            'shift' => 'required|in:pagi,siang,malam',
            'status' => 'required|in:aktif,cuti',
        ]);

        Housekeeper::create($validated);

        return redirect()->route('housekeeper.index')
            ->with('success', 'Data housekeeper berhasil ditambahkan.');
    }

    public function edit(Housekeeper $housekeeper)
    {
        return view('housekeeper.edit', compact('housekeeper'));
    }

    public function update(Request $request, Housekeeper $housekeeper)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'no_hp' => 'required|string|max:25',
            'area_penanganan' => 'required|string|max:120',
            'tugas_kebersihan_harian' => 'required|string',
            'shift' => 'required|in:pagi,siang,malam',
            'status' => 'required|in:aktif,cuti',
        ]);

        $housekeeper->update($validated);

        return redirect()->route('housekeeper.index')
            ->with('success', 'Data housekeeper berhasil diperbarui.');
    }

    public function destroy(Housekeeper $housekeeper)
    {
        $housekeeper->delete();

        return redirect()->route('housekeeper.index')
            ->with('success', 'Data housekeeper berhasil dihapus.');
    }
}