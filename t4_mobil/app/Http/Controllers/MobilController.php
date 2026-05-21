<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class MobilController extends Controller
{
    // Menampilkan data mobil
    public function index()
    {
        $mobils = Mobil::all();

        return view('mobil.index', compact('mobils'));
    }

    // Form tambah data
    public function create()
    {
        return view('mobil.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        Mobil::create([
            'nama_mobil' => $request->nama_mobil,
            'merek' => $request->merek,
            'tahun' => $request->tahun,
            'harga' => $request->harga,
        ]);

        return redirect('/mobil');
    }

    // Form edit
    public function edit($id)
    {
        $mobil = Mobil::findOrFail($id);

        return view('mobil.edit', compact('mobil'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $mobil->update([
            'nama_mobil' => $request->nama_mobil,
            'merek' => $request->merek,
            'tahun' => $request->tahun,
            'harga' => $request->harga,
        ]);

        return redirect('/mobil');
    }

    // Hapus data
    public function destroy($id)
    {
        $mobil = Mobil::findOrFail($id);

        $mobil->delete();

        return redirect('/mobil');
    }
}