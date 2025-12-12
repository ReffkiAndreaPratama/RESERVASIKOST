<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\User;

class AdminReservasiController extends Controller
{
    // Tampilkan semua reservasi
    public function index()
    {
        $reservasi = Reservasi::with(['kamar', 'user'])->orderBy('created_at', 'desc')->get();
        return view('admin.reservasi.index', compact('reservasi'));
    }

    // Form tambah reservasi baru
    public function create()
    {
        $kamar = Kamar::where('status', 'tersedia')->get();
        $users = User::all(); // ← ubah dari $user ke $users
        return view('admin.reservasi.create', compact('kamar', 'users'));
    }

    // Simpan reservasi baru
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'kamar_id' => 'required|exists:kamar,id',
            'tanggal_reservasi' => 'required|date',
        ]);

        Reservasi::create($request->all());

        // Update status kamar menjadi 'terisi'
        $kamar = Kamar::find($request->kamar_id);
        $kamar->status = 'terisi';
        $kamar->save();

        return redirect()->route('admin.reservasi.index')->with('success', 'Reservasi berhasil dibuat.');
    }

    // Form edit reservasi
    public function edit(Reservasi $reservasi)
    {
        $kamar = Kamar::all();
        $users = User::all(); // ← ubah dari $user ke $users
        return view('admin.reservasi.edit', compact('reservasi', 'kamar', 'users'));
    }

    // Update reservasi
    public function update(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'kamar_id' => 'required|exists:kamar,id',
            'tanggal_reservasi' => 'required|date',
            'status_reservasi' => 'required|in:pending,selesai,batal',
        ]);

        $reservasi->update($request->all());

        return redirect()->route('admin.reservasi.index')->with('success', 'Reservasi berhasil diupdate.');
    }

    // Hapus reservasi
    public function destroy(Reservasi $reservasi)
    {
        // Update status kamar menjadi tersedia jika reservasi dihapus
        $kamar = Kamar::find($reservasi->kamar_id);
        $kamar->status = 'tersedia';
        $kamar->save();

        $reservasi->delete();
        return redirect()->route('admin.reservasi.index')->with('success', 'Reservasi berhasil dihapus.');
    }
}
