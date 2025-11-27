<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Buku
 * Merepresentasikan data buku yang tersedia di perpustakaan
 */
class Buku extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'buku';
    
    // Primary key
    protected $primaryKey = 'id_buku';
    
    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'judul_buku',
        'tgl_terbit',
        'nama_pengarang',
        'nama_penerbit',
    ];

    /**
     * Relasi: Buku dapat dipinjam berkali-kali
     * Many-to-many melalui detil_peminjaman
     */
    public function detilPeminjaman()
    {
        return $this->hasMany(DetilPeminjaman::class, 'id_buku', 'id_buku');
    }

    /**
     * Relasi: Buku terkait dengan banyak peminjaman
     */
    public function peminjaman()
    {
        return $this->belongsToMany(
            Peminjaman::class,
            'detil_peminjaman',
            'id_buku',
            'kode_pinjam',
            'id_buku',
            'kode_pinjam'
        );
    }
}