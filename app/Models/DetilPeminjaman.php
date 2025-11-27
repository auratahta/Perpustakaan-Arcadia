<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model DetilPeminjaman
 * Merepresentasikan detil buku-buku yang dipinjam per pemesanan
 * Tabel pivot untuk many-to-many relationship
 */
class DetilPeminjaman extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'detil_peminjaman';
    
    // Tidak ada primary key tunggal (composite key)
    protected $primaryKey = null;
    public $incrementing = false;
    
    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'kode_pinjam',
        'id_buku',
    ];

    /**
     * Relasi: Detil milik satu peminjaman
     */
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'kode_pinjam', 'kode_pinjam');
    }

    /**
     * Relasi: Detil untuk satu buku
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
}