<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan Halaman Register
    public function showRegister() {
        return view('register');
    }

    // Proses Simpan Data Register
    public function processRegister(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password), // Password di-enkripsi (hashed)
        ]);

        // Kalau sukses, arahin ke halaman login
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    // Tampilkan Halaman Login
    public function showLogin() {
        return view('login');
    }

    // Proses Cek Login
    public function processLogin(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            // intended() ini yg bikin fitur "lu login dulu kampank" berfungsi. 
            // Setelah login, dia akan dibalikin ke halaman laporan yg tadinya mau dia buka
            return redirect()->intended('/'); 
        }

        return back()->withErrors(['email' => 'Email atau password salah!']);
    }

    // Proses Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}