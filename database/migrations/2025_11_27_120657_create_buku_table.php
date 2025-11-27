<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel untuk menyimpan data buku yang tersedia di perpustakaan
     */
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id('id_buku'); // Primary key
            $table->string('judul_buku', 200); // Judul buku
            $table->date('tgl_terbit'); // Tanggal terbit buku
            $table->string('nama_pengarang', 100); // Nama pengarang
            $table->string('nama_penerbit', 100); // Nama penerbit
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};