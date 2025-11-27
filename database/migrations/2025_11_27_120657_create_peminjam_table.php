<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel untuk menyimpan data peminjam yang terdaftar di sistem
     */
    public function up(): void
    {
        Schema::create('peminjam', function (Blueprint $table) {
            $table->id('id_peminjam'); // Primary key
            $table->string('nama_peminjam', 100); // Nama lengkap peminjam
            $table->date('tgl_daftar'); // Tanggal pendaftaran
            $table->string('user_peminjam', 50)->unique(); // Username untuk login
            $table->string('pass_peminjam'); // Password (akan di-hash)
            $table->string('foto_peminjam')->nullable(); // Path foto peminjam
            $table->enum('status_peminjam', ['aktif', 'tidak aktif'])->default('aktif'); // Status akun
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjam');
    }
};