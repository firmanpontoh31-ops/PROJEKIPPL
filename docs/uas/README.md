# Laporan UAS — Basis Path Testing CatatUang

## Identitas

| Item | Keterangan |
|---|---|
| Nama mahasiswa | Firmansyah Pontoh |
| NIM | 531424004 |
| Kelas | A |
| Mata kuliah | Implementasi dan Pengujian Perangkat Lunak |
| Tahap | UAS |
| Branch pengembangan | `uas` |
| Commit dasar | `5a30df6` (commit terakhir branch `uts`) |
| Repository | `https://github.com/firmanpontoh31-ops/PROJEKIPPL` |
| Aplikasi uji | `https://catatuanguts.gt.tc` |
| Folder bukti | `docs/uas/bukti/` |

## 1. Objek pengujian

Fungsi yang diuji: `App\Services\TransaksiValidationService::validatePengeluaran()`.

File terkait:

| Berkas | Peran |
|---|---|
| `app/Services/TransaksiValidationService.php` | Fungsi yang diuji dan tiga fungsi bantu |
| `app/Http/Controllers/PengeluaranController.php` | Pemanggil fungsi dari route `POST /pengeluaran` |
| `app/Models/Transaksi.php` | Model tujuan penyimpanan hasil validasi |
| `resources/views/pengeluaran/index.blade.php` | Antarmuka form pengeluaran |
| `tests/Feature/PengeluaranTest.php` | 16 tes otomatis untuk fitur ini |

Fungsi ini dipilih karena semua aturan bisnis pengeluaran ada di satu tempat, punya pesan kesalahan sendiri per aturan, dan dapat diuji lewat antarmuka tanpa login.

## 2. Aturan validasi

| No | Aturan | Konstanta / sumber |
|---|---|---|
| 1 | Nama wajib diisi setelah `trim` | baris 40 |
| 2 | Nama maksimal 100 karakter (`mb_strlen`) | `MAX_NAMA` |
| 3 | Nominal harus berupa angka dan lebih besar dari 0 | `parseNominal()` |
| 4 | Kategori harus ada di database dan berjenis `pengeluaran` | `cariKategoriPengeluaran()` |
| 5 | Tanggal wajib diisi, format `Y-m-d`, dan nyata di kalender | `tanggalValid()` |
| 6 | Keterangan opsional, maksimal 255 karakter | `MAX_KETERANGAN` |

Fungsi mengumpulkan semua kesalahan, lalu melempar satu `ValidationException`. Fungsi tidak berhenti pada kesalahan pertama.

## 3. Control Flow Graph

| Ukuran | Nilai |
|---|---|
| Simpul (N) | 25 (N1–N25) |
| Edge (E) | 34 (e1–e34) |
| Komponen terhubung (P) | 1 |
| Predicate node | 10 (N2, N4, N7, N8, N11, N14, N15, N18, N20, N22) |
| V(G) = E − N + 2P | 34 − 25 + 2 = **11** |
| V(G) = predicate + 1 | 10 + 1 = **11** |
| Jalur total yang dapat dicapai | 109 |
| Jalur independen (basis) | 11 |

Kondisi gabungan dipecah per operan untuk menghormati short-circuit:

- `$nominal === null || $nominal <= 0` menjadi N7 lalu N8.
- `$tanggal === '' || ! tanggalValid($tanggal)` menjadi N14 lalu N15.

Simpul awal N1, simpul akhir N25.

## 4. Jalur independen

| Jalur | Urutan simpul |
|---|---|
| P1 | N1→N2→N4→N6→N7→N8→N10→N11→N13→N14→N15→N17→N18→N20→N22→N24→N25 |
| P2 | N1→N2→N3→N6→N7→N8→N10→N11→N13→N14→N15→N17→N18→N20→N21→N25 |
| P3 | N1→N2→N4→N5→N6→N7→N8→N10→N11→N13→N14→N15→N17→N18→N20→N21→N25 |
| P4 | N1→N2→N4→N6→N7→N9→N10→N11→N13→N14→N15→N17→N18→N20→N21→N25 |
| P5 | N1→N2→N4→N6→N7→N8→N9→N10→N11→N13→N14→N15→N17→N18→N20→N21→N25 |
| P6 | N1→N2→N4→N6→N7→N8→N10→N11→N12→N13→N14→N15→N17→N18→N20→N21→N25 |
| P7 | N1→N2→N4→N6→N7→N8→N10→N11→N13→N14→N16→N17→N18→N20→N21→N25 |
| P8 | N1→N2→N4→N6→N7→N8→N10→N11→N13→N14→N15→N16→N17→N18→N20→N21→N25 |
| P9 | N1→N2→N4→N6→N7→N8→N10→N11→N13→N14→N15→N17→N18→N19→N20→N21→N25 |
| P10 | N1→N2→N4→N6→N7→N8→N10→N11→N13→N14→N15→N17→N18→N20→N22→N23→N25 |
| P11 | N1→N2→N3→N6→N7→N8→N9→N10→N11→N13→N14→N15→N17→N18→N20→N21→N25 |

P11 tidak menambah edge baru, tetapi diperlukan agar basis berukuran 11 sesuai V(G).

## 5. Hasil eksekusi lewat antarmuka

Kondisi awal: Rp 30.000, 1 catatan. Kondisi akhir: Rp 56.234, 3 catatan (dua baris uji baru).

| ID | Jalur | Input utama | Hasil aktual | Status | Bukti |
|---|---|---|---|---|---|
| BP-01 | P1 | semua valid, nominal 25000 | notifikasi sukses, baris baru, total Rp 55.000 | PASS | `bukti/BP-01.png` |
| BP-02 | P2 | nama 4 spasi | error "Nama pengeluaran wajib diisi." | PASS | `bukti/BP-02.png` |
| BP-03 | P3 | nama 101 karakter | error "Nama pengeluaran maksimal 100 karakter." | PASS | `bukti/BP-03.png` |
| BP-04 | P4 | nominal `seribu` | error "Nominal harus berupa angka lebih besar dari 0." | PASS | `bukti/BP-04.png` |
| BP-05 | P5 | nominal `0` | error nominal yang sama | PASS | `bukti/BP-05.png` |
| BP-06 | P6 | kategori tidak dipilih | error "Kategori wajib dipilih dari daftar kategori pengeluaran." | PASS | `bukti/BP-06.png` |
| BP-07 | P7 | tanggal dikosongkan | error "Tanggal wajib diisi dengan format yang valid." | PASS | `bukti/BP-07.png` |
| BP-08 | P8 | tanggal tidak valid | tidak dapat dijalankan lewat UI | TIDAK FEASIBLE | `bukti/BP-08.png` |
| BP-09 | P9 | keterangan 256 karakter | error "Keterangan maksimal 255 karakter." | PASS | `bukti/BP-09.png` |
| BP-10 | P10 | keterangan 3 spasi | tersimpan, keterangan tampil "-" | PASS | `bukti/BP-10.png` |
| BP-11 | P11 | nama kosong dan nominal `0` | dua pesan kesalahan sekaligus | PASS | `bukti/BP-11.png` |

Ringkasan: 10 PASS, 0 FAIL, 1 tidak feasible.

### BP-08 tidak feasible

Input tanggal memakai `<input type="date">`. Browser mengosongkan nilai tanggal yang tidak sah. Percobaan `2026-02-31`, `2026-13-01`, dan `abc` semuanya tersimpan sebagai string kosong. Karena itu server selalu menerima tanggal kosong, dan yang berjalan adalah cabang D5a (BP-07), bukan D5b. Jalur P8 tetap teruji di level fungsi oleh `tests/Feature/PengeluaranTest.php`.

## 6. Analisis cacat

Tidak ditemukan cacat aplikasi dalam cakupan Basis Path Testing `validatePengeluaran()`. Semua hasil aktual sama dengan hasil yang diharapkan.

Pengamatan di luar cakupan (tidak diubah):

| No | Lokasi | Pengamatan | Status |
|---|---|---|---|
| O1 | `tanggalValid()` baris 222 | `$hasil !== null` tidak pernah salah karena Carbon melempar exception | kode berlebih, bukan cacat perilaku |
| O2 | service dan kolom `decimal(12,2)` | tidak ada batas atas nominal di service | risiko, belum diuji |
| O3 | `layouts/app.blade.php` | badge header masih "Tugas 1" | cacat label tampilan |
| O4 | `parseNominal()` | `25,000` dibaca 25, bukan 25000 | perilaku terdokumentasi |
| O5 | form tanggal | tanggal tidak sah tidak bisa dikirim dari UI | keterbatasan alat uji |

## 7. Regression test

```
php artisan test
Tests: 44 passed (141 assertions)
```

Isi: `PengeluaranTest` 16 tes, `PemasukanTest` 15 tes, `RiwayatTest` 13 tes.

## 8. Cara mengulang pengujian

1. Buka `https://catatuanguts.gt.tc/`.
2. Catat Total Pengeluaran dan Jumlah Catatan sebagai kondisi awal.
3. Isi form sesuai tabel pada bagian 5, lalu tekan "Simpan Pengeluaran".
4. Bandingkan pesan kesalahan atau notifikasi sukses dengan tabel.
5. Simpan tangkapan layar dengan nama `BP-xx.png` di `docs/uas/bukti/`.
6. Untuk BP-02 dan BP-11, isi nama dengan spasi saja. Untuk BP-03 dan BP-09, pakai penghitung karakter di form agar jumlahnya tepat.

## 9. Keterbatasan

1. BP-08 tidak dapat dijalankan lewat UI (lihat bagian 5).
2. Kategori berjenis pemasukan tidak muncul di dropdown, jadi cabang "jenis salah" hanya teruji di level fungsi.
3. Jalur tipe angka asli di `parseNominal` hanya tercapai lewat unit test, bukan lewat HTTP.
4. Dua baris data uji (Rp 25.000 dan Rp 1.234) masih ada di database hosting UTS.
