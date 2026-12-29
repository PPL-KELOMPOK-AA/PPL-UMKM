<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PemerintahAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.pemerintah.login');
    }

    public function login(Request $request)
    {
        $this->masukSebagai($request, 'pemerintah', 'pemerintah');

        return redirect()->route('pemerintah.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.pilih');
    }
}
