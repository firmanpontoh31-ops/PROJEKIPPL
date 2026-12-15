# Laporan UTS — CatatUang

## Identitas Mahasiswa

| Item | Keterangan |
|---|---|
| Nama mahasiswa | Firmansyah Pontoh |
| NIM | 531424004 |
| Kelas | A |
| Mata kuliah | Implementasi dan Pengujian Perangkat Lunak |
| Dosen pengampu | Belum diisi |

## 1. Identitas Aplikasi

| Item | Keterangan |
|---|---|
| Nama aplikasi | CatatUang |
| Judul | Aplikasi Pencatatan Pengeluaran Pribadi Mahasiswa Berbasis Web |
| Mata kuliah | Implementasi dan Pengujian Perangkat Lunak |
| Tahap | UTS (pengembangan dari Tugas 1) |
| Branch pengembangan | `uts` |
| Commit dasar | `f2a1ea237ad186b29f9da1945f696e6fe00ca6a1` |
| Repository | `https://github.com/firmanpontoh31-ops/PROJEKIPPL` |
| Website hosting saat ini | `http://catatuang.gt.tc` (masih versi Tugas 1, belum diperbarui ke UTS) |

## 2. Deskripsi Aplikasi

CatatUang adalah aplikasi web tanpa login untuk mencatat transaksi keuangan mahasiswa.
Pada tahap UTS, aplikasi memiliki tiga fitur utama:

1. Pencatatan pengeluaran.
2. Pencatatan pemasukan.
3. Riwayat transaksi gabungan pemasukan dan pengeluaran.

Aplikasi menyimpan data ke database, menampilkan daftar hasil pencatatan, melakukan
validasi backend, dan menyediakan filter serta pagination pada riwayat transaksi.

## 3. Teknologi yang Digunakan

| Bagian | Teknologi |
|---|---|
| Bahasa | PHP 8.4.26 |
| Framework | Laravel 13.46.0 |
| Database | MySQL (lokal/hosting), SQLite in-memory untuk pengujian otomatis |
| ORM | Eloquent |
| Tampilan | Laravel Blade, Bootstrap 5.3.3 (CDN), JavaScript standar |
| Arsitektur | MVC |
| Pengujian | PHPUnit 12 (`php artisan test`) |
| Version control | Git |

## 4. Fitur Pencatatan Pengeluaran

Fitur ini dipertahankan dari Tugas 1.

- Form input: nama, kategori, nominal, tanggal, keterangan opsional.
- Validasi backend melalui `TransaksiValidationService::validatePengeluaran()`.
- Penyimpanan ke tabel `transaksi` dengan `jenis_transaksi = pengeluaran`.
- Daftar pengeluaran terbaru di atas.
- Pencarian langsung pada daftar.
- Total pengeluaran sederhana.
- Tampilan responsif.

## 5. Fitur Pencatatan Pemasukan

Fitur baru pada UTS.

- Form input: nama, kategori pemasukan, nominal, tanggal, keterangan opsional.
- Kategori pemasukan: Gaji, Beasiswa, Orang Tua, Lainnya.
- Validasi backend melalui `TransaksiValidationService::validatePemasukan()`.
- Penyimpanan ke tabel `transaksi` yang sama dengan `jenis_transaksi = pemasukan`.
- Daftar pemasukan terbaru di atas.
- Total pemasukan sederhana.
- Tampilan konsisten dengan fitur pengeluaran.

## 6. Fitur Riwayat Transaksi

Fitur baru pada UTS.

- Menampilkan gabungan data pemasukan dan pengeluaran.
- Urutan berdasarkan tanggal terbaru, lalu ID terbaru.
- Pagination 15 data per halaman.
- Filter:
  - Semua transaksi.
  - Pemasukan.
  - Pengeluaran.
  - Rentang tanggal (`tanggal_awal` dan `tanggal_akhir`).
- Kolom: nomor, nama, kategori, jenis, nominal, tanggal, keterangan.
- Nominal ditampilkan dalam format Rupiah.
- Penanda visual berbeda untuk pemasukan dan pengeluaran.
- Pesan yang sesuai ketika tidak ada transaksi atau filter tidak cocok.
- Tampilan responsif.

## 7. Penjelasan Perubahan Sistem

Perubahan dilakukan di branch `uts`, tanpa mengubah branch `tugas-1`.

File yang dibuat:

- `app/Http/Controllers/PemasukanController.php`
- `app/Http/Controllers/RiwayatController.php`
- `resources/views/pemasukan/index.blade.php`
- `resources/views/riwayat/index.blade.php`
- `tests/Feature/PemasukanTest.php`
- `tests/Feature/RiwayatTest.php`

File yang diubah:

- `app/Models/Transaksi.php` — ditambah `scopePemasukan()`.
- `app/Services/TransaksiValidationService.php` — ditambah `validatePemasukan()` dan `cariKategoriPemasukan()`; `validatePengeluaran()` tetap dipertahankan.
- `database/migrations/2026_12_10_000001_create_kategori_table.php` — unique diubah menjadi kombinasi `nama + jenis` agar kategori `Lainnya` dapat ada untuk pengeluaran dan pemasukan.
- `database/seeders/KategoriSeeder.php` — ditambah 4 kategori pemasukan.
- `routes/web.php` — ditambah route pemasukan dan riwayat.
- `resources/views/layouts/app.blade.php` — ditambah navigasi Pengeluaran, Pemasukan, Riwayat.

Tidak ada tabel baru. Skema yang sudah ada dimanfaatkan untuk pemasukan dan riwayat.

## 8. Fitur yang Diuji Menggunakan BVA

Fitur yang diuji: pencatatan pengeluaran.

Aturan yang diuji:

- Nama pengeluaran wajib diisi.
- Nama pengeluaran maksimal 100 karakter.
- Input lain (kategori, nominal, tanggal, keterangan) dibuat valid dan sama.

Karakter yang digunakan untuk seluruh kasus: `a`.

Input lain yang digunakan:

- Kategori: Hiburan
- Nominal: 25000
- Tanggal: 2026-12-13
- Keterangan: `BVA pengujian nama`

Pengujian dilakukan melalui antarmuka aplikasi menggunakan Chrome DevTools Protocol. Form tidak menggunakan atribut HTML `maxlength`, sehingga input 101 karakter tetap terkirim ke backend.

## 9. Aturan Batas Maksimal Nama Transaksi 100 Karakter

Aturan bisnis berada di `TransaksiValidationService`:

- `MAX_NAMA = 100`.
- Jika nama kosong: ditolak.
- Jika panjang nama lebih dari 100 karakter: ditolak.
- Jika panjang nama 100 karakter atau kurang: diterima.

Pengujian BVA memfokuskan batas 99, 100, dan 101 karakter.

## 10. Tabel Test Case 99, 100, dan 101 Karakter

| No | Test Case | Input | Expected Result | Actual Result | Status | Bukti |
|---|---|---|---|---|---|---|
| TC01 | Nama 99 karakter | nama = 99 karakter `a`, input lain valid | Sistem menerima dan menyimpan data | Pesan sukses tampil, daftar pengeluaran bertambah menjadi 4 catatan | Pass | `docs/bva-tc01-nama-99.png` |
| TC02 | Nama 100 karakter | nama = 100 karakter `a`, input lain valid | Sistem menerima dan menyimpan data | Pesan sukses tampil, daftar pengeluaran bertambah menjadi 5 catatan | Pass | `docs/bva-tc02-nama-100.png` |
| TC03 | Nama 101 karakter | nama = 101 karakter `a`, input lain valid | Sistem menolak input dan menampilkan validasi | Pesan `Nama pengeluaran maksimal 100 karakter.` tampil di bawah field nama, field ditandai merah, isian 101 karakter tetap ada, daftar tetap 5 catatan | Pass | `docs/bva-tc03-nama-101.png` |

Screenshot TC01 dan TC02 berukuran 778 x 457 piksel. Screenshot TC03 berukuran
1280 x 900 piksel dan sudah digulir ke field nama agar pesan validasi terlihat.
Screenshot TC03 diambil ulang pada 13 Desember 2026 pukul 20.29 dari pengujian
ulang melalui antarmuka lokal.

## 11. Expected Result dan Actual Result

- TC01 expected: diterima. Actual: diterima. Status: Pass.
- TC02 expected: diterima. Actual: diterima. Status: Pass.
- TC03 expected: ditolak. Actual: ditolak. Status: Pass.

Hasil aktual sesuai dengan aturan validasi backend.

## 12. Status Pass/Fail

| Test Case | Status |
|---|---|
| TC01 | Pass |
| TC02 | Pass |
| TC03 | Pass |

Seluruh pengujian BVA yang dilakukan lulus.

## 13. Bukti Screenshot

| Test Case | File |
|---|---|
| TC01 | `docs/bva-tc01-nama-99.png` |
| TC02 | `docs/bva-tc02-nama-100.png` |
| TC03 | `docs/bva-tc03-nama-101.png` |

Screenshot diambil langsung dari hasil pengujian antarmuka dan bukan dibuat secara manual.

<!-- pagebreak -->

### TC01 — nama 99 karakter (diterima)

![TC01 nama 99 karakter](bva-tc01-nama-99.png)

<!-- pagebreak -->

### TC02 — nama 100 karakter (diterima)

![TC02 nama 100 karakter](bva-tc02-nama-100.png)

<!-- pagebreak -->

### TC03 — nama 101 karakter (ditolak)

![TC03 nama 101 karakter](bva-tc03-nama-101.png)

## 14. Kesimpulan Pengujian

Batas validasi nama transaksi 100 karakter bekerja sesuai spesifikasi:

- 99 karakter diterima.
- 100 karakter diterima.
- 101 karakter ditolak dengan pesan validasi yang jelas.

Validasi backend menjadi acuan utama karena form menggunakan `novalidate` dan input nama tidak memakai `maxlength`.

## Ringkasan Hasil Pengujian Otomatis

| Kondisi | Test | Assertions |
|---|---:|---:|
| Awal audit (Tugas 1) | 16 | 53 |
| Setelah UTS | 44 | 141 |

Rincian setelah UTS:

- `PengeluaranTest`: 16 test.
- `PemasukanTest`: 17 test.
- `RiwayatTest`: 11 test.

Hasil akhir: **44 passed, 141 assertions**.

## Ringkasan Akhir Project

Project CatatUang pada branch `uts` telah memiliki:

1. Pencatatan pengeluaran (fitur Tugas 1 tetap berfungsi).
2. Pencatatan pemasukan.
3. Riwayat transaksi gabungan dengan filter dan pagination.
4. Validasi backend untuk pengeluaran dan pemasukan.
5. Pengujian otomatis dan BVA yang lulus.

Branch `tugas-1` dan `main` tidak diubah selama pengembangan UTS. Website hosting masih menggunakan versi Tugas 1.

## Pekerjaan yang Masih Tersisa

1. Meninjau dan menyetujui perubahan branch `uts`.
2. Melakukan commit dan push ke GitHub setelah persetujuan (branch `uts`).
3. Mengisi nama dosen pengampu di halaman awal laporan.
4. Menyediakan ekspor percakapan UTS (`docs/sesi-chat-uts.pdf`).
5. Melakukan redeploy hosting jika versi UTS perlu dipublikasikan.
6. Melanjutkan ke tahap UAS sesuai rencana pengembangan.

## Data yang Perlu Dilengkapi

- Nama dosen pengampu belum diisi karena datanya belum diberikan.
- Jika repository akan dinilai dari branch tertentu, pastikan branch default GitHub diatur sesuai kebutuhan (saat ini default adalah `tugas-1`).