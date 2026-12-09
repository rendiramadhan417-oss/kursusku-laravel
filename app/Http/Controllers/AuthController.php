<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        // Memeriksa username dan password
        if (Auth::attempt($credentials, $remember)) {

            // Memperbarui session setelah login
            $request->session()->regenerate();

            // Mengambil data akun yang login
            $user = Auth::user();

            // Admin dan Operator masuk ke Dashboard
            if (in_array($user->role, ['admin', 'operator'], true)) {
                return redirect()->intended(route('dashboard'))
                    ->with('success', 'Login berhasil. Selamat datang di Dashboard KursusKu!');
            }

            // Jika role tidak sesuai, logout kembali
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Akun tidak memiliki hak akses.',
                ]);
        }

        // Jika username atau password salah
        return back()
            ->withErrors([
                'username' => 'Username atau password salah.',
            ])
            ->onlyInput('username');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda berhasil logout.');
    }
}
