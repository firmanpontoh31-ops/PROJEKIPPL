# CatatUang

**Aplikasi Pencatatan Pengeluaran Pribadi Mahasiswa Berbasis Web**

UTS — Mata Kuliah Implementasi dan Pengujian Perangkat Lunak.

Repository: <https://github.com/firmanpontoh31-ops/PROJEKIPPL>
Branch versi Tugas 1: **`tugas-1`**
Branch versi UTS: **`uts`**

---

## 1. Deskripsi Aplikasi

CatatUang adalah aplikasi web untuk mencatat pengeluaran dan pemasukan harian
mahasiswa. Pengguna dapat mengisi nama transaksi, memilih kategori, memasukkan
nominal dan tanggal, menambahkan keterangan opsional, lalu menyimpan catatan ke
database. Hasil pencatatan langsung tampil pada daftar di halaman yang sama, dan
seluruh transaksi dapat dilihat pada halaman riwayat.

Aplikasi dapat langsung dibuka dan dicoba **tanpa login** dan **tanpa registrasi**.

## 2. Masalah yang Diselesaikan

Mahasiswa sering mencatat pengeluaran secara manual, hanya mengandalkan ingatan,
atau tidak mencatat sama sekali. Akibatnya mereka:

- sulit mengetahui jumlah pengeluaran sehari-hari,
- tidak tahu ke mana uangnya digunakan,
- sulit mengevaluasi kebiasaan pengeluaran,
- sulit mengontrol penggunaan uang.

CatatUang menyediakan satu tempat sederhana untuk mencatat pengeluaran secara
terstruktur sehingga data tersimpan rapi di database dan mudah dilihat kembali.

## 3. Pengguna Sasaran

Mahasiswa yang ingin mencatat pengeluaran pribadinya dengan cara yang sederhana.

## 4. Fitur Utama (Ruang Lingkup UTS)

Pada UTS ada **tiga fitur utama**:

### 4.1 Pencatatan pengeluaran (dari Tugas 1)

1. Melihat halaman utama aplikasi (tanpa login).
2. Mengisi form pengeluaran: nama, kategori, nominal, tanggal, keterangan.
3. Validasi input di backend (Laravel).
4. Penyimpanan data ke database MySQL.
5. Notifikasi berhasil atau pesan kesalahan yang jelas.
6. Melihat daftar pengeluaran yang benar-benar tersimpan di database.
7. Total pengeluaran sederhana sebagai pendukung fitur pencatatan.

### 4.2 Pencatatan pemasukan (baru di UTS)

1. Membuka halaman `/pemasukan`.
2. Mengisi form pemasukan: nama, kategori pemasukan, nominal, tanggal, keterangan.
3. Kategori pemasukan: Gaji, Beasiswa, Orang Tua, Lainnya.
4. Validasi backend melalui `TransaksiValidationService::validatePemasukan()`.
5. Data disimpan ke tabel `transaksi` dengan `jenis_transaksi = pemasukan`.
6. Daftar pemasukan terbaru dan total pemasukan tampil di halaman yang sama.

### 4.3 Riwayat transaksi (baru di UTS)

1. Membuka halaman `/riwayat`.
2. Menampilkan gabungan pemasukan dan pengeluaran, terbaru di atas.
3. Pagination 15 data per halaman.
4. Filter jenis transaksi: semua, pemasukan, pengeluaran.
5. Filter rentang tanggal: `tanggal_awal` dan `tanggal_akhir`.
6. Nominal tampil dalam format Rupiah dengan penanda jenis transaksi.

**Tidak termasuk** pada tahap UTS: dashboard keuangan, manajemen anggaran, grafik,
laporan keuangan, login/registrasi. Fitur tersebut direncanakan pada UAS.

## 5. Teknologi yang Digunakan

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.4, Laravel 13 |
| Database | MySQL 8 (InnoDB) |
| ORM | Eloquent |
| Frontend | Laravel Blade, Bootstrap 5 (CDN), JavaScript standar |
| Arsitektur | MVC |
| Pengujian | PHPUnit 12 (`php artisan test`) |

## 6. Persyaratan Instalasi

- PHP >= 8.3 dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `json`
- Composer 2
- MySQL 8 (atau MariaDB yang kompatibel)
- Git (opsional)

## 7. Cara Clone Repository

Source code berada di akar repository (tidak di dalam subfolder). Untuk versi UTS,
clone branch `uts`:

```bash
git clone -b uts https://github.com/firmanpontoh31-ops/PROJEKIPPL.git catatuang
cd catatuang
```

Untuk versi Tugas 1, ganti `uts` menjadi `tugas-1`:

```bash
git clone -b tugas-1 https://github.com/firmanpontoh31-ops/PROJEKIPPL.git catatuang
```

### Strategi branch

| Branch | Isi |
|---|---|
| `tugas-1` | Versi yang dikumpulkan untuk Tugas 1: satu fitur utama, pencatatan pengeluaran |
| `uts` | Versi UTS: pengeluaran, pemasukan, dan riwayat transaksi |
| `main` | Titik awal pengembangan lanjutan menuju UTS dan UAS |

Pengembangan UTS dilakukan pada branch `uts`, sehingga isi `tugas-1` tetap utuh
sebagai arsip versi Tugas 1.

## 8. Cara Install Dependency

```bash
composer install
```

## 9. Cara Mengatur File `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Buka `.env` dan sesuaikan bagian database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=catatuang
DB_USERNAME=root
DB_PASSWORD=
```

File `.env` **tidak boleh** diunggah ke GitHub (sudah masuk `.gitignore`).
Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan pengaturan MySQL di komputer Anda.

## 10. Cara Membuat Database

```bash
mysql -u root -p -e "CREATE DATABASE catatuang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atau buat lewat phpMyAdmin dengan nama database `catatuang`.

## 11. Cara Menjalankan Migration

```bash
php artisan migrate
```

## 12. Cara Menjalankan Seeder

```bash
php artisan db:seed
```

Atau sekaligus migration + seeder:

```bash
php artisan migrate --seed
```

Seeder mengisi 8 kategori pengeluaran contoh: Makanan dan Minuman, Transportasi,
Kebutuhan Kuliah, Internet dan Pulsa, Kebutuhan Pribadi, Hiburan, Kesehatan, Lainnya.
Seeder juga mengisi 4 kategori pemasukan: Gaji, Beasiswa, Orang Tua, Lainnya.

> Daftar pengeluaran awalnya kosong dan menampilkan pesan "Belum ada catatan
> pengeluaran". Tambahkan data melalui form untuk melihatnya tampil.

## 13. Cara Menjalankan Aplikasi

```bash
php artisan serve
```

Buka <http://127.0.0.1:8000> di browser. Tidak perlu login.

## 14. Cara Menjalankan Testing

```bash
php artisan test
```

Pengujian otomatis menggunakan SQLite in-memory (diatur di `phpunit.xml`), jadi
tidak mengubah data MySQL Anda.

## 15. Struktur Project dan Alur MVC

```
app/
├── Http/Controllers/PengeluaranController.php   # Controller pengeluaran
├── Http/Controllers/PemasukanController.php     # Controller pemasukan
├── Http/Controllers/RiwayatController.php       # Controller riwayat transaksi
├── Models/Kategori.php                          # Model kategori
├── Models/Transaksi.php                         # Model transaksi
└── Services/TransaksiValidationService.php      # Aturan validasi bisnis
database/
├── migrations/                                  # Struktur tabel
│   ├── ..._create_kategori_table.php
│   └── ..._create_transaksi_table.php
└── seeders/KategoriSeeder.php                   # Data kategori contoh
resources/views/
├── layouts/app.blade.php                        # Layout + Bootstrap 5 + navigasi
├── pengeluaran/index.blade.php                  # Form + daftar pengeluaran
├── pemasukan/index.blade.php                    # Form + daftar pemasukan
└── riwayat/index.blade.php                      # Riwayat + filter + pagination
routes/web.php                                   # Definisi URL
tests/Feature/PengeluaranTest.php                # Pengujian pengeluaran
tests/Feature/PemasukanTest.php                  # Pengujian pemasukan
tests/Feature/RiwayatTest.php                    # Pengujian riwayat
```

### Alur data dari Route sampai View

**Melihat halaman (GET `/`)**

1. **Route** `routes/web.php` → `PengeluaranController@index`
2. **Controller** mengambil daftar kategori, daftar pengeluaran, dan total
3. **Model** `Kategori` dan `Transaksi` menjalankan query lewat Eloquent ke **database MySQL**
4. **View** `pengeluaran/index.blade.php` menampilkan form dan daftar hasil query

**Menyimpan data (POST `/pengeluaran`)**

1. **Route** → `PengeluaranController@store`
2. **Controller** meneruskan input ke `TransaksiValidationService`
3. **Service** memeriksa aturan bisnis; jika gagal, melempar `ValidationException`
   sehingga pengguna kembali ke form beserta pesan kesalahan dan isian sebelumnya
4. Jika valid, **Model** `Transaksi::create()` menyimpan ke **database**
5. **Controller** mengarahkan kembali ke halaman utama dengan notifikasi sukses
6. **View** menampilkan notifikasi sukses dan data terbaru dari database

## 16. Aturan Validasi

| Field | Aturan | Pesan kesalahan |
|---|---|---|
| Nama | Wajib, maksimal 100 karakter | "Nama pengeluaran wajib diisi." / "Nama pengeluaran maksimal 100 karakter." (pemasukan: "Nama pemasukan ...") |
| Kategori | Wajib dipilih, harus ada di database, jenis harus sesuai (pengeluaran/pemasukan) | "Kategori wajib dipilih dari daftar kategori pengeluaran." (pemasukan: "Kategori wajib dipilih dari daftar kategori pemasukan.") |
| Nominal | Angka, lebih besar dari 0 | "Nominal harus berupa angka lebih besar dari 0." |
| Tanggal | Wajib, format valid `YYYY-MM-DD` | "Tanggal wajib diisi dengan format yang valid." |
| Keterangan | Opsional, maksimal 255 karakter | "Keterangan maksimal 255 karakter." |

Catatan penting untuk pengujian BVA pada UTS: input nama **tidak** memakai atribut
HTML `maxlength`, dan form memakai `novalidate`, sehingga validasi backend benar-benar
dapat diuji (misalnya input 101 karakter tetap terkirim ke server dan ditolak Laravel).

## 17. Hasil Pengujian yang Sudah Dilakukan

Pengujian otomatis (`php artisan test`) — **44 test, 141 assertion, semuanya lulus**:

- `PengeluaranTest`: 16 test
- `PemasukanTest`: 17 test
- `RiwayatTest`: 11 test

Cakupan pengujian pengeluaran:

- halaman utama dapat dibuka tanpa login
- daftar kosong menampilkan pesan "Belum ada catatan pengeluaran"
- pengeluaran valid tersimpan dan tampil di daftar (format Rupiah)
- keterangan boleh kosong
- nama kosong ditolak
- nama 100 karakter diterima, 101 karakter ditolak
- nominal nol, negatif, dan bukan angka ditolak
- kategori kosong, tidak ada, dan kategori pemasukan ditolak
- tanggal kosong / tidak valid (contoh 2026-02-31) ditolak
- keterangan 256 karakter ditolak
- kategori dari database tampil pada form

Pemeriksaan manual melalui browser/HTTP:

- Data valid tersimpan di tabel `transaksi` (MySQL) dan tampil pada daftar
- Pesan kesalahan tampil di bawah field yang salah dan isian sebelumnya tetap terisi
- Data tidak valid tidak menambah baris baru di database

### Pengujian BVA (UTS)

BVA dilakukan pada fitur pengeluaran untuk aturan nama maksimal 100 karakter:

| Test Case | Input | Hasil | Bukti |
|---|---|---|---|
| TC01 | nama 99 karakter | diterima, data tersimpan | `docs/bva-tc01-nama-99.png` |
| TC02 | nama 100 karakter | diterima, data tersimpan | `docs/bva-tc02-nama-100.png` |
| TC03 | nama 101 karakter | ditolak, pesan "Nama pengeluaran maksimal 100 karakter." | `docs/bva-tc03-nama-101.png` |

Ketiga kasus berstatus **Pass**. Laporan lengkap ada di
[`docs/laporan-uts-catatuang.md`](docs/laporan-uts-catatuang.md).

Yang **belum** diverifikasi: Basis Path Testing (direncanakan pada UAS), serta
tampilan pada perangkat fisik (responsif menggunakan grid Bootstrap, belum diuji di
perangkat nyata).

## 18. Dokumentasi Sesi LLM

Lihat folder [`docs/`](docs/) untuk salinan sesi chat yang digunakan dalam
pengerjaan tugas, termasuk transkrip Tugas 1 dan UTS.

## 19. Keamanan Data

Aplikasi ini tidak memakai login dan ditujukan untuk demonstrasi. Pada deployment
publik, gunakan data contoh dan **jangan** memasukkan data keuangan pribadi yang
sensitif. File `.env` tidak boleh diunggah ke GitHub.

## 20. Deployment (InfinityFree)

Aplikasi sudah berjalan di hosting gratis InfinityFree:

- Alamat: **http://catatuang.gt.tc**
- **Catatan:** hosting masih versi **Tugas 1** (hanya pencatatan pengeluaran).
  Fitur UTS (pemasukan dan riwayat) baru ada di branch `uts` dan belum di-deploy.
- PHP hosting: 8.4.28 (Laravel 13 membutuhkan minimal PHP 8.3)
- Database: MySQL `sql300.infinityfree.com`, nama `if0_43663691_catatuang`

### Susunan folder di hosting

Hosting ini membatasi PHP hanya pada folder `htdocs` (`open_basedir`), sehingga
folder aplikasi tidak bisa diletakkan di luar web root seperti konfigurasi biasa.
Susunan yang dipakai:

```
htdocs/
├── index.php          # pintu masuk, mengarah ke htdocs/laravel
├── .htaccess          # aturan rewrite + blokir akses ke folder laravel
├── favicon.ico
├── robots.txt
└── laravel/           # seluruh aplikasi (app, config, routes, vendor, .env, ...)
```

Akses web ke `htdocs/laravel/` ditutup lewat aturan `RewriteRule ^laravel($|/) - [F,L]`
sehingga folder aplikasi dan `.env` tidak bisa dibuka dari browser (diuji: 403).

### Langkah deploy yang dipakai

1. `composer install --no-dev --optimize-autoloader` di salinan proyek.
2. Buat `APP_KEY` produksi dengan `php artisan key:generate --force`.
3. Ubah `public/index.php` agar memuat `__DIR__.'/laravel/vendor/autoload.php'`
   dan `__DIR__.'/laravel/bootstrap/app.php'`.
4. Kemas `htdocs` dan `laravel` menjadi ZIP, unggah lewat FTP (`ftpupload.net`),
   lalu ekstrak di server dengan skrip PHP sementara.
5. Jalankan `migrate --force` dan `db:seed --force` lewat skrip PHP sementara
   (hosting tidak menyediakan SSH), lalu hapus skrip tersebut.
6. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis.

Pada deployment, `SESSION_DRIVER`, `CACHE_STORE`, dan `QUEUE_CONNECTION` diset ke
`file`/`sync` agar tidak membebani batas koneksi database hosting.
