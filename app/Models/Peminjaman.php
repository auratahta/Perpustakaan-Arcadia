<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Peminjaman
 * Merepresentasikan data pemesanan peminjaman buku
 */
class Peminjaman extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'peminjaman';
    
    // Primary key
    protected $primaryKey = 'kode_pinjam';
    
    // Primary key bukan auto-increment
    public $incrementing = false;
    
    // Tipe primary key
    protected $keyType = 'string';
    
    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'kode_pinjam',
        'id_admin',
        'id_peminjam',
        'tgl_pesan',
        'tgl_ambil',
        'tgl_wajibkembali',
        'tgl_kembali',
        'status_pinjam',
    ];

    /**
     * Relasi: Peminjaman milik satu peminjam
     */
    public function peminjam()
    {
        return $this->belongsTo(Peminjam::class, 'id_peminjam', 'id_peminjam');
    }

    /**
     * Relasi: Peminjaman diproses oleh satu admin
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    /**
     * Relasi: Peminjaman memiliki banyak detil buku
     */
    public function detilPeminjaman()
    {
        return $this->hasMany(DetilPeminjaman::class, 'kode_pinjam', 'kode_pinjam');
    }

    /**
     * Relasi: Peminjaman terkait dengan banyak buku
     */
    public function buku()
    {
        return $this->belongsToMany(
            Buku::class,
            'detil_peminjaman',
            'kode_pinjam',
            'id_buku',
            'kode_pinjam',
            'id_buku'
        );
    }

    /**
     * Generate kode pinjam otomatis
     * Format: P001, P002, dst
     */
    public static function generateKodePinjam()
    {
        $lastPinjam = self::orderBy('kode_pinjam', 'desc')->first();
        
        if (!$lastPinjam) {
            return 'P001';
        }
        
        $lastNumber = intval(substr($lastPinjam->kode_pinjam, 1));
        $newNumber = $lastNumber + 1;
        
        return 'P' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}