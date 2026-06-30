<?php
// app/Http/Controllers/AuthController.php
// SOAL 03: Login dengan validasi dari database (bukan data statis)

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * SOAL 03: Validasi form login + autentikasi dari database
     */
    public function login(Request $request)
    {
        // 1. Validasi input form
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        // 2. Autentikasi dari database (bukan data statis)
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                             ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        // 3. Jika gagal, kembalikan error spesifik
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah. Periksa kembali.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil keluar.');
    }
}
