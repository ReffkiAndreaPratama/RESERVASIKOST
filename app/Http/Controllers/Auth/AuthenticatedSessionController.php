<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Tangani request login.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Lakukan autentikasi
        $request->authenticate();

        // Regenerate session
        $request->session()->regenerate();

        // Redirect berdasarkan role / is_admin
        if (auth()->user()->is_admin) {
            // Admin diarahkan ke dashboard admin
            return redirect()->route('admin.dashboard');
        }

        // User biasa diarahkan ke dashboard user
        return redirect()->route('dashboard');
    }

    /**
     * Logout user.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
