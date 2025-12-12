<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kamar;

class AdminKamarController extends Controller
{
    public function index()
    {
        $kamar = Kamar::all();
        return view('admin.kamar.index', compact('kamar'));
    }

    public function create()
    {
        return view('admin.kamar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kamar' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'status' => 'required|in:tersedia,terisi'
        ]);

        Kamar::create($request->all());

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('admin.kamar.edit', compact('kamar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kamar' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'keterangan' => 'nullable|string|max:500',
            'status' => 'required|in:tersedia,terisi',
        ]);


        $kamar = Kamar::findOrFail($id);
        $kamar->update($request->all());

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil diupdate');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil dihapus');
    }
}
