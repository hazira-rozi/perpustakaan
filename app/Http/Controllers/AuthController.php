<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function loginForm()
    {
        // Jika user sudah login, langsung arahkan ke dashboard masing-masing
        if (Auth::check()) {
            if (Auth::user()->role == 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/user/dashboard');
        }
        
        return view('auth.login'); // Nanti kita buat tampilan UI-nya
    }

    // Memproses data login
    public function login(Request $request)
    {
        // Validasi inputan harus diisi
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        // Cek kecocokan username dan password di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Arahkan sesuai hak akses (role)
            if (Auth::user()->role == 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
            
            return redirect()->intended('/user/dashboard');
        }

        // Jika salah, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    // Memproses proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}