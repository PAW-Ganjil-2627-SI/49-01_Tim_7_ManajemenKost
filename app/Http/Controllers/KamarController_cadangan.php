<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar; 

class KamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::all();
        return view('kamar', compact('kamar'));
    }

    public function create()
    {
        return view('tambah');
    }

    public function store(Request $request)
    {
      
        Kamar::create([
            'tipe' => $request->tipe,
            'nama' => $request->nama,
            'fasilitas' => $request->fasilitas,
            'uk_ruangan' => $request->uk_ruangan,
            'harga' => $request->harga,
        ]);

       
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil ditambahkan!');
    }
    public function destroy($id)
    {
        
        $kamar = Kamar::findOrFail($id);
        $kamar->delete();

     
        return redirect()->route('kamar.index')->with('success', 'Data kamar berhasil dihapus!');
    }
    public function edit($id)
    {
        // Ambil data kamar berdasarkan ID untuk ditampilkan di form edit
        $kamar = Kamar::findOrFail($id);
        return view('edit', compact('kamar'));
    }

    public function update(Request $request, $id)
    {
       
        $kamar = Kamar::findOrFail($id);
        $kamar->update([
            'tipe' => $request->tipe,
            'nama' => $request->nama,
            'fasilitas' => $request->fasilitas,
            'uk_ruangan' => $request->uk_ruangan,
            'harga' => $request->harga,
        ]);

        return redirect()->route('kamar.index')->with('success', 'Data kamar diperbarui!');
    }
}