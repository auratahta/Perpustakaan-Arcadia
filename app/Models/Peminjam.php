<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Model Peminjam
 * Merepresentasikan data peminjam buku di sistem
 */
class Peminjam extends Authenticatable
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'peminjam';
    
    // Primary key
    protected $primaryKey = 'id_peminjam';
    
    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'nama_peminjam',
        'tgl_daftar',
        'user_peminjam',
        'pass_peminjam',
        'foto_peminjam',
        'status_peminjam',
    ];
    
    // Kolom yang disembunyikan saat serialization
    protected $hidden = [
        'pass_peminjam',
    ];

    /**
     * Relasi: Peminjam memiliki banyak peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_peminjam', 'id_peminjam');
    }

    /**
     * Override method untuk authentication
     * Menggunakan pass_peminjam sebagai password field
     */
    public function getAuthPassword()
    {
        return $this->pass_peminjam;
    }
}