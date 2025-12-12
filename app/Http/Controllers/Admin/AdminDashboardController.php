<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Reservasi;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Total kamar
        $totalKamar = Kamar::count();

        // Kamar tersedia dan terisi
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();

        // Total reservasi
        $totalReservasi = Reservasi::count();

        // Statistik reservasi berdasarkan status
        $reservasiPending = Reservasi::where('status_reservasi', 'pending')->count();
        $reservasiSelesai = Reservasi::where('status_reservasi', 'selesai')->count();
        $reservasiBatal = Reservasi::where('status_reservasi', 'batal')->count();

        // 5 reservasi terbaru
        $recentReservasi = Reservasi::with(['kamar', 'user'])->orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalKamar',
            'kamarTersedia',
            'kamarTerisi',
            'totalReservasi',
            'reservasiPending',
            'reservasiSelesai',
            'reservasiBatal',
            'recentReservasi'
        ));
    }
}
