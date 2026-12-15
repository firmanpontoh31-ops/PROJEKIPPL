<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel kategori.
     *
     * Kolom `jenis` dipakai untuk membedakan kategori pengeluaran dan
     * pemasukan. Pada Tugas 1 hanya kategori dengan jenis "pengeluaran"
     * yang di-seed dan ditampilkan.
     */
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->enum('jenis', ['pengeluaran', 'pemasukan'])->default('pengeluaran');
            // Nama kategori boleh sama untuk jenis berbeda (mis. "Lainnya"),
            // tetapi tetap unik dalam satu jenis.
            $table->unique(['nama', 'jenis']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};
