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
   public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

    $request->session()->regenerate();

    $user = Auth::user();

    // REDIRECT BERDASARKAN ROLE
    switch ($user->role) {

        case 'admin':
            return redirect()->route('admin.dashboard');

        case 'mahasiswa':
            return redirect()->route('mahasiswa.dashboard');

        case 'dosen':
            return redirect()->route('dosen.dashboard');

        case 'mitra':
            return redirect()->route('mitra.dashboard');

        default:
            return redirect('/');
    }
}

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
