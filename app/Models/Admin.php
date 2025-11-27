<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Model Admin
 * Merepresentasikan data admin yang mengelola sistem
 */
class Admin extends Authenticatable
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'admin';
    
    // Primary key
    protected $primaryKey = 'id_admin';
    
    // Kolom yang boleh diisi mass assignment
    protected $fillable = [
        'nama_admin',
        'user_admin',
        'pass_admin',
    ];
    
    // Kolom yang disembunyikan saat serialization
    protected $hidden = [
        'pass_admin',
    ];

    /**
     * Relasi: Admin memproses banyak peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_admin', 'id_admin');
    }

    /**
     * Override method untuk authentication
     * Menggunakan pass_admin sebagai password field
     */
    public function getAuthPassword()
    {
        return $this->pass_admin;
    }
}