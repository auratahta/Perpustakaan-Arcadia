<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller untuk manajemen buku (CRUD)
 */
class BukuController extends Controller
{
    /**
     * Tampilkan halaman daftar buku
     */
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $buku = Buku::orderBy('created_at', 'desc')->get();

        return view('admin.buku.index', compact('buku', 'admin'));
    }

    /**
     * Tampilkan form tambah buku
     */
    public function create()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.buku.create', compact('admin'));
    }

    /**
     * Simpan buku baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'judul_buku' => 'required|string|max:200',
            'tgl_terbit' => 'required|date',
            'nama_pengarang' => 'required|string|max:100',
            'nama_penerbit' => 'required|string|max:100',
        ]);

        // Buat buku baru
        Buku::create([
            'judul_buku' => $request->judul_buku,
            'tgl_terbit' => $request->tgl_terbit,
            'nama_pengarang' => $request->nama_pengarang,
            'nama_penerbit' => $request->nama_penerbit,
        ]);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit buku
     */
    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        $buku = Buku::findOrFail($id);

        return view('admin.buku.edit', compact('buku', 'admin'));
    }

    /**
     * Update data buku
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'judul_buku' => 'required|string|max:200',
            'tgl_terbit' => 'required|date',
            'nama_pengarang' => 'required|string|max:100',
            'nama_penerbit' => 'required|string|max:100',
        ]);

        // Update buku
        $buku = Buku::findOrFail($id);
        $buku->update([
            'judul_buku' => $request->judul_buku,
            'tgl_terbit' => $request->tgl_terbit,
            'nama_pengarang' => $request->nama_pengarang,
            'nama_penerbit' => $request->nama_penerbit,
        ]);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil diupdate!');
    }

    /**
     * Hapus buku
     */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        
        // Cek apakah buku sedang dipinjam
        $dipinjam = $buku->detilPeminjaman()
            ->whereHas('peminjaman', function($query) {
                $query->whereIn('status_pinjam', ['diproses', 'disetujui']);
            })->exists();

        if ($dipinjam) {
            return back()->withErrors(['error' => 'Buku tidak dapat dihapus karena sedang dipinjam!']);
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}