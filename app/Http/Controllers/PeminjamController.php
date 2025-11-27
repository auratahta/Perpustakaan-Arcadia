<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\DetilPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk fitur-fitur peminjam
 */
class PeminjamController extends Controller
{
    /**
     * Dashboard peminjam - tampilkan daftar peminjaman
     */
    public function dashboard()
    {
        $peminjam = Auth::guard('peminjam')->user();
        
        // Ambil semua peminjaman milik peminjam yang login
        $peminjaman = Peminjaman::with(['buku', 'admin'])
            ->where('id_peminjam', $peminjam->id_peminjam)
            ->orderBy('tgl_pesan', 'desc')
            ->get();

        return view('peminjam.dashboard', compact('peminjaman', 'peminjam'));
    }

    /**
     * Tampilkan form pemesanan peminjaman baru
     */
    public function createPeminjaman()
    {
        $peminjam = Auth::guard('peminjam')->user();
        $bukuList = Buku::all(); // Ambil semua buku untuk dropdown
        
        return view('peminjam.create-peminjaman', compact('peminjam', 'bukuList'));
    }

    /**
     * Simpan pemesanan peminjaman baru
     */
    public function storePeminjaman(Request $request)
    {
        // Validasi input
        $request->validate([
            'tgl_ambil' => 'required|date|after_or_equal:today',
            'buku_ids' => 'required|array|min:1',
            'buku_ids.*' => 'exists:buku,id_buku',
        ]);

        $peminjam = Auth::guard('peminjam')->user();
        
        // Generate kode pinjam otomatis
        $kodePinjam = Peminjaman::generateKodePinjam();
        
        // Hitung tanggal wajib kembali (7 hari dari tanggal ambil)
        $tglAmbil = $request->tgl_ambil;
        $tglWajibKembali = date('Y-m-d', strtotime($tglAmbil . ' +7 days'));

        // Buat peminjaman baru
        $peminjaman = Peminjaman::create([
            'kode_pinjam' => $kodePinjam,
            'id_peminjam' => $peminjam->id_peminjam,
            'tgl_pesan' => now()->toDateString(),
            'tgl_ambil' => $tglAmbil,
            'tgl_wajibkembali' => $tglWajibKembali,
            'status_pinjam' => 'diproses',
        ]);

        // Simpan detil buku yang dipinjam
        foreach ($request->buku_ids as $bukuId) {
            DetilPeminjaman::create([
                'kode_pinjam' => $kodePinjam,
                'id_buku' => $bukuId,
            ]);
        }

        return redirect()->route('peminjam.dashboard')
            ->with('success', 'Pemesanan berhasil dibuat! Kode Pinjam: ' . $kodePinjam);
    }

    /**
     * Tampilkan detail peminjaman
     */
    public function detailPeminjaman($kodePinjam)
    {
        $peminjam = Auth::guard('peminjam')->user();
        
        // Ambil peminjaman dengan relasi buku
        $peminjaman = Peminjaman::with(['buku', 'admin'])
            ->where('kode_pinjam', $kodePinjam)
            ->where('id_peminjam', $peminjam->id_peminjam)
            ->firstOrFail();

        return view('peminjam.detail-peminjaman', compact('peminjaman', 'peminjam'));
    }
}