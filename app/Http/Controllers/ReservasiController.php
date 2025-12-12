<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Kamar;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    // Tampilkan daftar reservasi milik user login
    public function index()
    {
        $reservasi = Reservasi::with('kamar')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reservasi.index', compact('reservasi'));
    }

    // Tampilkan form untuk membuat reservasi baru
    public function create($kamarId)
    {
        $kamar = Kamar::findOrFail($kamarId);

        // Pastikan kamar masih tersedia
        if ($kamar->status !== 'tersedia') {
            return redirect()->back()->with('error', 'Kamar sudah terisi.');
        }

        return view('reservasi.create', compact('kamar'));
    }

    // Simpan reservasi baru dari user
    public function store(Request $request)
    {
        // Validasi input form
        $request->validate([
            'kamar_id' => 'required|exists:kamar,id',
            'tanggal_reservasi' => 'required|date',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'status_reservasi' => 'nullable|string|in:pending,selesai,batal',
        ]);

        // Cek apakah kamar masih tersedia
        $kamar = Kamar::findOrFail($request->kamar_id);
        if ($kamar->status !== 'tersedia') {
            return redirect()->back()->with('error', 'Kamar sudah dipesan.');
        }

        // Simpan data reservasi baru
        Reservasi::create([
            'user_id' => Auth::id(),
            'kamar_id' => $request->kamar_id,
            'tanggal_reservasi' => $request->tanggal_reservasi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status_reservasi' => $request->status_reservasi ?? 'pending',
        ]);

        // Update status kamar menjadi "terisi"
        $kamar->update(['status' => 'terisi']);

        return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dibuat.');
    }

    // Batalkan atau hapus reservasi user
    // Batalkan reservasi tanpa menghapus data
public function batal($id)
{
    $reservasi = Reservasi::findOrFail($id);

    // Cek apakah reservasi milik user login
    if ($reservasi->user_id !== Auth::id()) {
        abort(403, 'Anda tidak diizinkan membatalkan reservasi ini.');
    }

    // Ubah status menjadi 'batal'
    $reservasi->status_reservasi = 'batal';
    $reservasi->save();

    // Ubah status kamar menjadi tersedia lagi
    if ($reservasi->kamar) {
        $reservasi->kamar->update(['status' => 'tersedia']);
    }

    return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dibatalkan.');
}
}
