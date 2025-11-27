<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Mengisi data awal untuk admin dan buku sesuai requirement
     */
    public function run(): void
    {
        // Seed 1 Admin
        DB::table('admin')->insert([
            'nama_admin' => 'Administrator',
            'user_admin' => 'admin',
            'pass_admin' => Hash::make('admin123'), // Password: admin123
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Seed 10 Buku
        $buku = [
            [
                'judul_buku' => 'Pemrograman Web',
                'tgl_terbit' => '2023-01-15',
                'nama_pengarang' => 'Budi Raharjo',
                'nama_penerbit' => 'Informatika',
            ],
            [
                'judul_buku' => 'Machine Learning Dasar',
                'tgl_terbit' => '2023-03-20',
                'nama_pengarang' => 'Andi Susanto',
                'nama_penerbit' => 'Penerbit Media',
            ],
            [
                'judul_buku' => 'Analisis dan Visualisasi Data',
                'tgl_terbit' => '2023-05-10',
                'nama_pengarang' => 'Dewi Lestari',
                'nama_penerbit' => 'Gramedia',
            ],
            [
                'judul_buku' => 'Algoritma dan Pemrograman',
                'tgl_terbit' => '2022-11-05',
                'nama_pengarang' => 'Prof. Ahmad Dahlan',
                'nama_penerbit' => 'Andi Publisher',
            ],
            [
                'judul_buku' => 'Enterprise Architecture',
                'tgl_terbit' => '2023-02-28',
                'nama_pengarang' => 'Sarah Johnson',
                'nama_penerbit' => 'Tech Books',
            ],
            [
                'judul_buku' => 'Database Design Fundamentals',
                'tgl_terbit' => '2022-09-18',
                'nama_pengarang' => 'Michael Chen',
                'nama_penerbit' => 'Pearson',
            ],
            [
                'judul_buku' => 'PHP 8 New Features',
                'tgl_terbit' => '2023-04-12',
                'nama_pengarang' => 'Rahman Hidayat',
                'nama_penerbit' => 'Informatika',
            ],
            [
                'judul_buku' => 'Git Version Control',
                'tgl_terbit' => '2023-06-01',
                'nama_pengarang' => 'Linda Wijaya',
                'nama_penerbit' => 'Elex Media',
            ],
            [
                'judul_buku' => 'RESTful API Development',
                'tgl_terbit' => '2023-07-15',
                'nama_pengarang' => 'Riko Pratama',
                'nama_penerbit' => 'Gramedia',
            ],
            [
                'judul_buku' => 'Web Security Best Practices',
                'tgl_terbit' => '2022-12-22',
                'nama_pengarang' => 'Dr. Siti Nurhaliza',
                'nama_penerbit' => 'Andi Publisher',
            ],
        ];

        foreach ($buku as $item) {
            DB::table('buku')->insert([
                'judul_buku' => $item['judul_buku'],
                'tgl_terbit' => $item['tgl_terbit'],
                'nama_pengarang' => $item['nama_pengarang'],
                'nama_penerbit' => $item['nama_penerbit'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Seeded 1 admin and 10 books successfully!');
    }
}