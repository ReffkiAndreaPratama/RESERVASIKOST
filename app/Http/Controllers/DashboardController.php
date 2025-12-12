<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Semua kamar
        $kamar = Kamar::all();

        // Semua reservasi user login
        $reservasi = Reservasi::with('kamar')
            ->where('user_id', Auth::id())
            ->orderBy('tanggal_reservasi', 'desc')
            ->get();

        return view('dashboard', compact('kamar', 'reservasi'));
    }
}
