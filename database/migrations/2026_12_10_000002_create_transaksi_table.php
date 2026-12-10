<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel transaksi.
     *
     * Pada Tugas 1 aplikasi hanya menulis data dengan jenis_transaksi =
     * "pengeluaran", tetapi kolomnya sudah disiapkan agar pencatatan
     * pemasukan dapat ditambahkan pada UTS tanpa membuat ulang tabel.
     */
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')
                ->constrained('kategori')
                ->restrictOnDelete();
            $table->enum('jenis_transaksi', ['pengeluaran', 'pemasukan'])->default('pengeluaran');
            $table->string('nama', 100);
            // DECIMAL dipakai agar nominal uang tidak mengalami pembulatan
            // seperti pada tipe FLOAT/DOUBLE.
            $table->decimal('nominal', 12, 2);
            $table->date('tanggal');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();

            // Mempercepat daftar pengeluaran terbaru.
            $table->index(['jenis_transaksi', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
