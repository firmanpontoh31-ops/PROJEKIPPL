# Arsip Sesi Chat LLM — UAS CatatUang

Folder ini menyimpan transkrip percakapan Freebuff yang dipakai saat mengerjakan UAS.

## Status berkas

| Berkas | Status | Keterangan |
|---|---|---|
| `sesi-chat-uas.md` | **Belum ada** | Menunggu ekspor dari aplikasi Freebuff (menu Export Chat) |
| `sesi-chat-uas.zip` | Belum ada | Simpan hanya bila aplikasi memberi berkas ZIP asli |
| `README.md` | Ada | Berkas ini |

Ekspor tidak dapat dilakukan oleh agen. Fitur Export Chat ada di antarmuka aplikasi dan harus dijalankan pemilik akun.

## Cara mengekspor

1. Buka sesi UAS CatatUang di Freebuff.
2. Jalankan **Export Chat**.
3. Simpan dengan nama berkas **baru**, misalnya `freebuff-chat-uas.md`.
   Nama `freebuff-chat-2026-12-10T12-25-52.576Z.md` sudah dipakai, jadi ekspor akan gagal bila memakai nama itu.
4. Pindahkan berkas ke folder ini dengan nama `sesi-chat-uas.md`.
5. Jalankan penyamaran kredensial (lihat di bawah).
6. Buka berkas untuk memastikan isinya dapat dibaca.

## Isi yang harus ada di transkrip

Percakapan UAS berlangsung 19 Desember 2026 dan berisi 11 tahap:

| Tahap | Isi |
|---|---|
| 1 | Audit kode dan pemilihan fungsi `validatePengeluaran()` |
| 2 | Analisis perilaku fungsi |
| 3 | Control Flow Graph dan V(G) = 11 |
| 4 | Desain 11 kasus uji basis path |
| 5 | Eksekusi basis path lewat antarmuka, 10 PASS, 1 tidak feasible |
| 6 | Analisis cacat dan regression test |
| 7 | Pembuatan branch `uas` |
| 8 | Pemeriksaan akhir sebelum commit |
| 9 | Deployment InfinityFree ke `catatuanguas.gt.tc` |
| 10 | Verifikasi website UAS |
| 11 | Persiapan transkrip (berkas ini) |

## Penyamaran kredensial

Transkrip asli memuat password MySQL akun hosting dan kunci aplikasi. Nilai itu harus diganti dengan teks `[disembunyikan]` sebelum diserahkan.

Alat bantu sudah tersedia di `storage/app/mask.mjs` (tidak masuk git):

```
node storage/app/mask.mjs <berkas-asli> docs/sesi-chat/uas/sesi-chat-uas.md
```

Hasil uji alat pada arsip lama: 75 nilai sensitif diganti, tidak ada password tersisa, jumlah baris tetap sama.

Yang disamarkan:

1. Password MySQL akun hosting.
2. Nilai `APP_KEY` dan semua kunci bergaya `base64:...`.
3. Baris `DB_PASSWORD`, `DB_USERNAME`, `APP_KEY`, `MYSQL_PASSWORD`, `MYSQL_USERNAME`.
4. Kalimat yang menyebut password atau kata sandi beserta nilainya.
5. Token akses gaya GitHub.

Isi percakapan lain tidak diubah.

## Arsip sesi sebelumnya

Tersimpan di luar folder ini:

| Berkas | Cakupan |
|---|---|
| `freebuff-chat-2026-12-10T12-25-52.576Z.md` (akar repo) | Tugas 1 sampai UTS, 22.090 baris |
| `SesiChatFreebuff.zip` (akar repo) | salinan transkrip Tugas 1 |
| `SESI CHAT UTS.zip` (akar repo) | salinan transkrip sampai UTS |
| `docs/sesi-chat/tugas-1/` | transkrip Tugas 1 versi Markdown dan PDF |
| `docs/sesi-chat/uts/README.md` | catatan bahwa transkrip UTS belum diekspor |

Arsip asli tidak dihapus. Berkas lama itu memuat password MySQL 26 kali, jadi jangan diserahkan tanpa penyamaran.

## Pemeriksaan berkas

Setelah transkrip tersedia, periksa:

1. Berkas dapat dibuka sebagai teks biasa (Markdown).
2. Jumlah baris sesuai dengan berkas asli.
3. Pencarian `password`, `DB_PASSWORD`, dan `base64:` tidak menemukan nilai asli.
4. Semua 11 tahap UAS muncul di dalamnya.
