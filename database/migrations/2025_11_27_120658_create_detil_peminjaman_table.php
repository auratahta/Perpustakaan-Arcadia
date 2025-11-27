<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel untuk menyimpan detil buku-buku yang dipinjam per pemesanan
     * Relasi many-to-many antara peminjaman dan buku
     */
    public function up(): void
    {
        Schema::create('detil_peminjaman', function (Blueprint $table) {
            // Composite primary key (kode_pinjam + id_buku)
            $table->string('kode_pinjam', 20); // Kode peminjaman
            $table->unsignedBigInteger('id_buku'); // ID buku yang dipinjam
            $table->timestamps(); // created_at & updated_at
            
            // Set composite primary key
            $table->primary(['kode_pinjam', 'id_buku']);
            
            // Foreign key constraints
            $table->foreign('kode_pinjam')->references('kode_pinjam')->on('peminjaman')->onDelete('cascade');
            $table->foreign('id_buku')->references('id_buku')->on('buku')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detil_peminjaman');
    }
};