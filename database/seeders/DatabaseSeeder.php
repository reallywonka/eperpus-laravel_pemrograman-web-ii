<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Buku::insert([
            [
                'kode_buku' => 'BK-001',
                'judul_buku' => 'Pemrograman Web Modern dengan Laravel',
                'penulis' => 'Fajar Maulana',
                'kategori' => 'Pemrograman',
                'stok' => 8,
                'harga' => 125000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_buku' => 'BK-002',
                'judul_buku' => 'Python untuk Data Science & Machine Learning',
                'penulis' => 'Andi Wijaya',
                'kategori' => 'Pemrograman',
                'stok' => 5,
                'harga' => 145000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_buku' => 'BK-003',
                'judul_buku' => 'Perancangan & Administrasi Basis Data MySQL',
                'penulis' => 'Siti Nabila',
                'kategori' => 'Basis Data',
                'stok' => 6,
                'harga' => 110000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_buku' => 'BK-004',
                'judul_buku' => 'Optimasi Query SQL Tingkat Lanjut',
                'penulis' => 'Budi Santoso',
                'kategori' => 'Basis Data',
                'stok' => 0,
                'harga' => 130000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_buku' => 'BK-005',
                'judul_buku' => 'Switching, Routing, dan Keamanan Jaringan',
                'penulis' => 'Rizky Pratama',
                'kategori' => 'Jaringan',
                'stok' => 4,
                'harga' => 150000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_buku' => 'BK-006',
                'judul_buku' => 'Administrasi Server Linux & Firewall',
                'penulis' => 'Dimas Saputra',
                'kategori' => 'Jaringan',
                'stok' => 7,
                'harga' => 135000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}