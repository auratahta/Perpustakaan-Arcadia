<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetilPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk fitur-fitur admin
 */
class AdminController extends Controller
{
    /**
     * Dashboard admin - tampilkan semua peminjaman
     */
    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();
        
        // Ambil semua peminjaman dengan relasi peminjam dan buku
        $peminjaman = Peminjaman::with(['peminjam', 'buku', 'admin'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('peminjaman', 'admin'));
    }

    /**
     * Tampilkan detail peminjaman untuk admin
     */
    public function detailPeminjaman($kodePinjam)
    {
        $admin = Auth::guard('admin')->user();
        
        // Ambil peminjaman dengan relasi
        $peminjaman = Peminjaman::with(['peminjam', 'buku', 'detilPeminjaman.buku'])
            ->where('kode_pinjam', $kodePinjam)
            ->firstOrFail();

        return view('admin.detail-peminjaman', compact('peminjaman', 'admin'));
    }

    /**
     * Hapus buku dari daftar peminjaman
     */
    public function hapusBukuPeminjaman(Request $request, $kodePinjam)
    {
        $request->validate([
            'id_buku' => 'required|exists:buku,id_buku',
        ]);

        // Hapus buku dari detil peminjaman
        DetilPeminjaman::where('kode_pinjam', $kodePinjam)
            ->where('id_buku', $request->id_buku)
            ->delete();

        return back()->with('success', 'Buku berhasil dihapus dari daftar peminjaman.');
    }

    /**
     * Setujui peminjaman
     */
    public function setujuiPeminjaman($kodePinjam)
    {
        $admin = Auth::guard('admin')->user();
        
        // Update status peminjaman
        $peminjaman = Peminjaman::where('kode_pinjam', $kodePinjam)->firstOrFail();
        
        // Cek apakah masih ada buku yang dipinjam
        $jumlahBuku = DetilPeminjaman::where('kode_pinjam', $kodePinjam)->count();
        
        if ($jumlahBuku == 0) {
            return back()->withErrors(['error' => 'Tidak dapat menyetujui peminjaman tanpa buku!']);
        }

        $peminjaman->update([
            'status_pinjam' => 'disetujui',
            'id_admin' => $admin->id_admin,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Peminjaman berhasil disetujui!');
    }

    /**
     * Tolak peminjaman
     */
    public function tolakPeminjaman($kodePinjam)
    {
        $admin = Auth::guard('admin')->user();
        
        // Update status peminjaman
        $peminjaman = Peminjaman::where('kode_pinjam', $kodePinjam)->firstOrFail();
        
        $peminjaman->update([
            'status_pinjam' => 'ditolak',
            'id_admin' => $admin->id_admin,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Peminjaman berhasil ditolak!');
    }

    /**
     * Konfirmasi pengembalian buku
     */
    public function konfirmasiPengembalian($kodePinjam)
    {
        $admin = Auth::guard('admin')->user();
        
        // Update status peminjaman menjadi selesai
        $peminjaman = Peminjaman::where('kode_pinjam', $kodePinjam)
            ->where('status_pinjam', 'disetujui')
            ->firstOrFail();

        $peminjaman->update([
            'status_pinjam' => 'selesai',
            'tgl_kembali' => now()->toDateString(),
            'id_admin' => $admin->id_admin,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pengembalian buku berhasil dikonfirmasi!');
    }
}