<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Mengisi kategori pengeluaran contoh.
     *
     * Menggunakan updateOrCreate supaya seeder aman dijalankan berulang
     * tanpa membuat data ganda.
     */
    public function run(): void
    {
        $kategoriPengeluaran = [
            'Makanan dan Minuman',
            'Transportasi',
            'Kebutuhan Kuliah',
            'Internet dan Pulsa',
            'Kebutuhan Pribadi',
            'Hiburan',
            'Kesehatan',
            'Lainnya',
        ];

        foreach ($kategoriPengeluaran as $nama) {
            Kategori::updateOrCreate(
                ['nama' => $nama, 'jenis' => 'pengeluaran'],
                ['jenis' => 'pengeluaran']
            );
        }

        $kategoriPemasukan = [
            'Gaji',
            'Beasiswa',
            'Orang Tua',
            'Lainnya',
        ];

        foreach ($kategoriPemasukan as $nama) {
            Kategori::updateOrCreate(
                ['nama' => $nama, 'jenis' => 'pemasukan'],
                ['jenis' => 'pemasukan']
            );
        }
    }
}
