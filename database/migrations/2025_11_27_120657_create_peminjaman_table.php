<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Tabel untuk menyimpan data pemesanan peminjaman buku
     */
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->string('kode_pinjam', 20)->primary(); // Primary key - kode unik peminjaman
            $table->unsignedBigInteger('id_admin')->nullable(); // ID admin yang memproses
            $table->unsignedBigInteger('id_peminjam'); // ID peminjam yang memesan
            $table->date('tgl_pesan'); // Tanggal pemesanan
            $table->date('tgl_ambil')->nullable(); // Tanggal pengambilan buku
            $table->date('tgl_wajibkembali')->nullable(); // Tanggal wajib pengembalian
            $table->date('tgl_kembali')->nullable(); // Tanggal pengembalian aktual
            $table->enum('status_pinjam', ['diproses', 'disetujui', 'ditolak', 'selesai'])->default('diproses'); // Status peminjaman
            $table->timestamps(); // created_at & updated_at
            
            // Foreign key constraints
            $table->foreign('id_admin')->references('id_admin')->on('admin')->onDelete('set null');
            $table->foreign('id_peminjam')->references('id_peminjam')->on('peminjam')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};