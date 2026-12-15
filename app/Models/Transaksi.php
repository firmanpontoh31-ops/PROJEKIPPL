<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory;

    public const JENIS_PENGELUARAN = 'pengeluaran';

    public const JENIS_PEMASUKAN = 'pemasukan';

    /**
     * @var string
     */
    protected $table = 'transaksi';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'kategori_id',
        'jenis_transaksi',
        'nama',
        'nominal',
        'tanggal',
        'keterangan',
    ];

    /**
     * Konversi tipe data otomatis saat membaca dari database.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'tanggal' => 'date',
        ];
    }

    /**
     * Setiap transaksi dimiliki oleh satu kategori.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /**
     * Scope khusus data pengeluaran, dipakai halaman utama Tugas 1.
     */
    public function scopePengeluaran(Builder $query): Builder
    {
        return $query->where('jenis_transaksi', self::JENIS_PENGELUARAN);
    }

    /**
     * Scope khusus data pemasukan.
     */
    public function scopePemasukan(Builder $query): Builder
    {
        return $query->where('jenis_transaksi', self::JENIS_PEMASUKAN);
    }

    /**
     * Format nominal menjadi Rupiah, contoh: Rp 25.000.
     */
    public function nominalRupiah(): string
    {
        return 'Rp '.number_format((float) $this->nominal, 0, ',', '.');
    }
}
