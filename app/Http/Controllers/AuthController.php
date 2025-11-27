<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Controller untuk handle authentication (login, register, logout)
 */
class AuthController extends Controller
{
    /**
     * Tampilkan halaman landing page
     */
    public function index()
    {
        return view('landing');
    }

    /**
     * Tampilkan halaman login
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Tampilkan halaman register peminjam
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi peminjam baru
     */
    public function register(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_peminjam' => 'required|string|max:100',
            'user_peminjam' => 'required|string|max:50|unique:peminjam,user_peminjam',
            'pass_peminjam' => 'required|string|min:6',
            'foto_peminjam' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle upload foto
        $fotoPath = null;
        if ($request->hasFile('foto_peminjam')) {
            $fotoPath = $request->file('foto_peminjam')->store('foto_peminjam', 'public');
        }

        // Buat peminjam baru
        Peminjam::create([
            'nama_peminjam' => $request->nama_peminjam,
            'tgl_daftar' => now()->toDateString(),
            'user_peminjam' => $request->user_peminjam,
            'pass_peminjam' => Hash::make($request->pass_peminjam),
            'foto_peminjam' => $fotoPath,
            'status_peminjam' => 'aktif',
        ]);

        // Redirect ke login dengan notifikasi sukses
        return redirect()->route('login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    /**
     * Proses login untuk peminjam dan admin
     */
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|in:peminjam,admin',
        ]);

        $username = $request->username;
        $password = $request->password;
        $role = $request->role;

        // Login sebagai Peminjam
        if ($role === 'peminjam') {
            $peminjam = Peminjam::where('user_peminjam', $username)->first();
            
            if ($peminjam && Hash::check($password, $peminjam->pass_peminjam)) {
                // Cek status peminjam
                if ($peminjam->status_peminjam !== 'aktif') {
                    return back()->withErrors(['error' => 'Akun Anda tidak aktif. Hubungi admin.']);
                }
                
                // Login berhasil
                Auth::guard('peminjam')->login($peminjam);
                return redirect()->route('peminjam.dashboard')->with('success', 'Login berhasil!');
            }
        }

        // Login sebagai Admin
        if ($role === 'admin') {
            $admin = Admin::where('user_admin', $username)->first();
            
            if ($admin && Hash::check($password, $admin->pass_admin)) {
                // Login berhasil
                Auth::guard('admin')->login($admin);
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil!');
            }
        }

        // Login gagal
        return back()->withErrors(['error' => 'Username atau password salah!'])->withInput();
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        // Logout dari guard peminjam
        if (Auth::guard('peminjam')->check()) {
            Auth::guard('peminjam')->logout();
        }

        // Logout dari guard admin
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Logout berhasil!');
    }
}