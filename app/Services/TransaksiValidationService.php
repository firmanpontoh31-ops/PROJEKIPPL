<?php

namespace App\Services;

use App\Models\Kategori;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

/**
 * Mengumpulkan aturan bisnis pencatatan pengeluaran di satu tempat.
 *
 * Dipisahkan dari Controller agar:
 * 1. Controller tetap tipis (hanya mengatur alur permintaan).
 * 2. Aturan dapat diuji terpisah melalui PHPUnit.
 * 3. Fungsi ini siap dianalisis dengan Basis Path Testing pada UAS,
 *    karena setiap kondisi memiliki cabang dan pesan kesalahan sendiri.
 */
class TransaksiValidationService
{
    public const MAX_NAMA = 100;

    public const MAX_KETERANGAN = 255;

    /**
     * Memvalidasi data form pengeluaran.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed> data yang sudah bersih dan siap disimpan
     *
     * @throws ValidationException jika ada aturan yang dilanggar
     */
    public function validatePengeluaran(array $input): array
    {
        $errors = [];

        // 1. Nama pengeluaran: wajib diisi dan maksimal 100 karakter.
        $nama = trim((string) ($input['nama'] ?? ''));

        if ($nama === '') {
            $errors['nama'] = 'Nama pengeluaran wajib diisi.';
        } elseif (mb_strlen($nama) > self::MAX_NAMA) {
            $errors['nama'] = 'Nama pengeluaran maksimal '.self::MAX_NAMA.' karakter.';
        }

        // 2. Nominal: harus angka dan lebih besar dari 0.
        $nominal = $this->parseNominal($input['nominal'] ?? null);

        if ($nominal === null || $nominal <= 0) {
            $errors['nominal'] = 'Nominal harus berupa angka lebih besar dari 0.';
        }

        // 3. Kategori: wajib dipilih, harus ada di database, dan berjenis pengeluaran.
        $kategori = $this->cariKategoriPengeluaran($input['kategori_id'] ?? null);

        if ($kategori === null) {
            $errors['kategori_id'] = 'Kategori wajib dipilih dari daftar kategori pengeluaran.';
        }

        // 4. Tanggal: wajib diisi dan berformat YYYY-MM-DD.
        $tanggal = trim((string) ($input['tanggal'] ?? ''));

        if ($tanggal === '' || ! $this->tanggalValid($tanggal)) {
            $errors['tanggal'] = 'Tanggal wajib diisi dengan format yang valid.';
        }

        // 5. Keterangan: opsional, maksimal 255 karakter.
        $keterangan = trim((string) ($input['keterangan'] ?? ''));

        if (mb_strlen($keterangan) > self::MAX_KETERANGAN) {
            $errors['keterangan'] = 'Keterangan maksimal '.self::MAX_KETERANGAN.' karakter.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return [
            'kategori_id' => $kategori->id,
            'jenis_transaksi' => Transaksi::JENIS_PENGELUARAN,
            'nama' => $nama,
            'nominal' => $nominal,
            'tanggal' => $tanggal,
            'keterangan' => $keterangan === '' ? null : $keterangan,
        ];
    }

    /**
     * Memvalidasi data form pemasukan.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed> data yang sudah bersih dan siap disimpan
     *
     * @throws ValidationException jika ada aturan yang dilanggar
     */
    public function validatePemasukan(array $input): array
    {
        $errors = [];

        $nama = trim((string) ($input['nama'] ?? ''));

        if ($nama === '') {
            $errors['nama'] = 'Nama pemasukan wajib diisi.';
        } elseif (mb_strlen($nama) > self::MAX_NAMA) {
            $errors['nama'] = 'Nama pemasukan maksimal '.self::MAX_NAMA.' karakter.';
        }

        $nominal = $this->parseNominal($input['nominal'] ?? null);

        if ($nominal === null || $nominal <= 0) {
            $errors['nominal'] = 'Nominal harus berupa angka lebih besar dari 0.';
        }

        $kategori = $this->cariKategoriPemasukan($input['kategori_id'] ?? null);

        if ($kategori === null) {
            $errors['kategori_id'] = 'Kategori wajib dipilih dari daftar kategori pemasukan.';
        }

        $tanggal = trim((string) ($input['tanggal'] ?? ''));

        if ($tanggal === '' || ! $this->tanggalValid($tanggal)) {
            $errors['tanggal'] = 'Tanggal wajib diisi dengan format yang valid.';
        }

        $keterangan = trim((string) ($input['keterangan'] ?? ''));

        if (mb_strlen($keterangan) > self::MAX_KETERANGAN) {
            $errors['keterangan'] = 'Keterangan maksimal '.self::MAX_KETERANGAN.' karakter.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return [
            'kategori_id' => $kategori->id,
            'jenis_transaksi' => Transaksi::JENIS_PEMASUKAN,
            'nama' => $nama,
            'nominal' => $nominal,
            'tanggal' => $tanggal,
            'keterangan' => $keterangan === '' ? null : $keterangan,
        ];
    }

    /**
     * Mengubah input nominal menjadi angka.
     *
     * Menerima "25000", "25000.50", "25.000", atau "Rp 25.000".
     */
    protected function parseNominal(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        if (! is_string($value)) {
            return null;
        }

        $bersih = trim($value);
        $bersih = (string) preg_replace('/^rp\.?\s*/i', '', $bersih);
        // Buang titik pemisah ribuan (contoh: 25.000 -> 25000).
        $bersih = (string) preg_replace('/\.(?=\d{3}(\D|$))/', '', $bersih);
        // Koma desimal gaya Indonesia menjadi titik (contoh: 25000,50).
        $bersih = str_replace(',', '.', $bersih);

        if ($bersih === '' || ! is_numeric($bersih)) {
            return null;
        }

        return (float) $bersih;
    }

    /**
     * Mencari kategori pemasukan berdasarkan id.
     */
    protected function cariKategoriPemasukan(mixed $kategoriId): ?Kategori
    {
        if (! is_numeric($kategoriId)) {
            return null;
        }

        $kategori = Kategori::find((int) $kategoriId);

        if ($kategori === null || $kategori->jenis !== 'pemasukan') {
            return null;
        }

        return $kategori;
    }

    /**
     * Mencari kategori pengeluaran berdasarkan id.
     */
    protected function cariKategoriPengeluaran(mixed $kategoriId): ?Kategori
    {
        if (! is_numeric($kategoriId)) {
            return null;
        }

        $kategori = Kategori::find((int) $kategoriId);

        if ($kategori === null || $kategori->jenis !== Transaksi::JENIS_PENGELUARAN) {
            return null;
        }

        return $kategori;
    }

    /**
     * Memastikan tanggal benar-benar valid, bukan hanya berhasil di-parse.
     */
    protected function tanggalValid(string $tanggal): bool
    {
        try {
            $hasil = Carbon::createFromFormat('Y-m-d', $tanggal);
        } catch (\Throwable) {
            return false;
        }

        return $hasil !== null && $hasil->format('Y-m-d') === $tanggal;
    }
}
