# Catatan Teknis: Pengembangan UTS dan UAS

Dokumen ini **hanya rencana**. Belum ada fitur di bawah ini yang diimplementasikan
pada Tugas 1.

## 1. Fondasi yang sudah disiapkan

- Tabel `transaksi` sudah memiliki kolom `jenis_transaksi` dengan nilai
  `pengeluaran` / `pemasukan`.
- Tabel `kategori` sudah memiliki kolom `jenis` untuk memisahkan kategori
  pengeluaran dan pemasukan.
- Model `Transaksi` sudah memiliki konstanta `JENIS_PENGELUARAN` dan `JENIS_PEMASUKAN`,
  scope `pengeluaran()`, dan relasi ke `Kategori`.
- `TransaksiValidationService` sudah memeriksa kecocokan `kategori.jenis` dengan
  jenis transaksi yang akan disimpan.

Artinya, penambahan fitur berikutnya tidak memerlukan perubahan struktur tabel inti.

## 2. Menambahkan pencatatan pemasukan (UTS)

1. Tambahkan kategori pemasukan pada `KategoriSeeder` (jenis `pemasukan`):
   Uang Saku, Beasiswa, Pekerjaan Sampingan, Hadiah, Pemasukan Lainnya.
2. Buat `PemasukanController` dengan pola yang sama seperti `PengeluaranController`.
3. Tambahkan method `validatePemasukan()` pada `TransaksiValidationService` yang
   memakai aturan sama, tetapi memakai `Transaksi::JENIS_PEMASUKAN` dan mencari
   kategori berjenis `pemasukan`.
4. Tambahkan route `GET /pemasukan` dan `POST /pemasukan`.
5. Simpan dengan `jenis_transaksi = pemasukan`. Tidak perlu migration baru.

## 3. Menambahkan riwayat transaksi (UTS)

1. Buat `RiwayatController@index` yang mengambil seluruh transaksi:
   `Transaksi::with('kategori')->orderByDesc('tanggal')->get()`.
2. Tampilkan kolom jenis transaksi dengan badge berbeda (pemasukan / pengeluaran).
3. Tidak perlu mengubah tabel; data sudah berada di tabel yang sama.

## 4. Pengujian BVA (UTS)

Aturan: nama transaksi wajib diisi dan maksimal 100 karakter.

| Panjang nama | Ekspektasi |
|---:|---|
| 99 | Diterima |
| 100 | Diterima |
| 101 | Ditolak |

Yang sudah dipastikan pada Tugas 1:

- Backend menolak nama lebih dari 100 karakter
  (`TransaksiValidationService::MAX_NAMA`).
- Kolom database `nama` bertipe `VARCHAR(100)`.
- Tidak ada atribut `maxlength` pada input nama, sehingga 101 karakter benar-benar
  terkirim ke server.
- Form memakai `novalidate` agar validasi HTML tidak menghentikan pengiriman data
  sebelum sampai ke backend.
- Pesan kesalahan ditampilkan di bawah field nama.

## 5. Basis Path Testing (UAS)

Fungsi yang direncanakan dianalisis:
`App\Services\TransaksiValidationService::validatePengeluaran()`.

Fungsi ini sudah dipanggil langsung oleh `PengeluaranController@store`, sehingga
jalur yang diuji adalah jalur kode yang benar-benar dipakai aplikasi. Percabangan
yang tersedia:

1. Nama kosong → pesan "Nama pengeluaran wajib diisi."
2. Nama lebih dari 100 karakter → pesan "Nama pengeluaran maksimal 100 karakter."
3. Nominal tidak valid / <= 0 → pesan "Nominal harus berupa angka lebih besar dari 0."
4. Kategori tidak ada atau bukan kategori pengeluaran → pesan kategori
5. Tanggal kosong / format salah → pesan tanggal
6. Keterangan lebih dari 255 karakter → pesan keterangan
7. Semua valid → data dikembalikan dan transaksi disimpan

CFG, node, edge, cyclomatic complexity, dan independent path **belum** dibuat karena
harus dihitung dari kode final setelah fitur UTS selesai.

## 6. Deployment (UAS, InfinityFree)

- Konfigurasi database sepenuhnya berasal dari `.env` (tidak ada host yang di-hardcode).
- Frontend memakai CDN Bootstrap 5, tidak bergantung pada hasil `npm run build`.
- Saat deploy, jalankan `php artisan migrate --seed --force` melalui menu yang
  tersedia di hosting, atau impor struktur database melalui phpMyAdmin.
- Arahkan document root ke folder `public/`.
- Status deployment belum diuji dan belum dapat diklaim berjalan.
