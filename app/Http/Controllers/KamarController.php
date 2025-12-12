<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    // Menampilkan semua kamar
    public function index()
    {
        $kamars = Kamar::all();
        return view('kamar.index', compact('kamars'));
    }

    // Menampilkan form tambah kamar
    public function create()
    {
        return view('kamar.create');
    }

    // Menyimpan data kamar baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kamar' => 'required|string',
            'harga' => 'required|numeric',
        ]);

        Kamar::create($validated);
        return redirect()->route('kamar.index');
    }
}
