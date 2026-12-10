<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seeder aplikasi.
     *
     * Aplikasi Tugas 1 tidak memakai login, jadi tidak ada data user
     * yang perlu dibuat. Yang dibutuhkan hanya kategori pengeluaran.
     */
    public function run(): void
    {
        $this->call([
            KategoriSeeder::class,
        ]);
    }
}
