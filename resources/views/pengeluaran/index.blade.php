@extends('layouts.app')

@section('title', 'CatatUang — Pencatatan Pengeluaran')

@push('styles')
<style>
    /* ---------- Sambutan + ringkasan ---------- */
    .hero {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.5rem;
        margin-bottom: 1.6rem;
    }

    .hero-teks { flex: 1 1 320px; min-width: 0; }

    .pill {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .3rem .7rem;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: var(--brand);
        background: var(--brand-soft);
        border: 1px solid color-mix(in srgb, var(--brand) 20%, transparent);
        margin-bottom: .8rem;
    }

    .hero h1 {
        font-size: clamp(1.6rem, 3.4vw, 2.35rem);
        font-weight: 800;
        line-height: 1.15;
        margin: 0 0 .5rem;
    }
    .hero h1 span {
        background: linear-gradient(120deg, var(--brand), var(--brand-2));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    .hero p {
        margin: 0;
        color: var(--text-soft);
        font-size: .93rem;
        max-width: 46ch;
    }

    .ringkasan {
        display: grid;
        grid-template-columns: repeat(2, minmax(150px, 1fr));
        gap: .85rem;
        flex: 0 1 auto;
    }

    .stat {
        position: relative;
        overflow: hidden;
        padding: 1rem 1.1rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--line);
        background: var(--surface);
        box-shadow: var(--shadow-sm);
        min-width: 0;
    }
    .stat::after {
        content: "";
        position: absolute;
        inset: auto -30% -60% auto;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: radial-gradient(circle, var(--brand-soft), transparent 70%);
        pointer-events: none;
    }
    .stat-label {
        display: block;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: .3rem;
    }
    .stat-nilai {
        display: block;
        font-size: 1.18rem;
        font-weight: 800;
        letter-spacing: -.02em;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .stat-nilai.kecil { font-size: 1rem; color: var(--text-soft); font-weight: 700; }

    /* ---------- Tata letak utama ---------- */
    .tata-letak {
        display: grid;
        grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
        gap: 1.35rem;
        align-items: start;
    }

    .panel { padding: 1.4rem; }
    .panel + .panel { margin-top: 1.35rem; }

    /* Formulir menempel saat daftar di-scroll (layar lebar). */
    @media (min-width: 992px) {
        .kolom-form { position: sticky; top: 88px; }
    }
    @media (max-width: 991.98px) {
        .tata-letak { grid-template-columns: minmax(0, 1fr); }
    }

    .panel-kepala {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: 1.15rem;
    }
    .panel-sub {
        margin: .15rem 0 0;
        font-size: .8rem;
        color: var(--muted);
    }

    /* ---------- Tabel responsif ---------- */
    .tabel-wadah { max-height: 560px; overflow: auto; border-radius: var(--radius-sm); border: 1px solid var(--line); }

    .tabel-info {
        font-size: .76rem;
        color: var(--muted);
        min-height: 1.1em;
    }

    @media (max-width: 767.98px) {
        .tabel-wadah { border: 0; max-height: none; }
        .table-modern thead { display: none; }
        .table-modern, .table-modern tbody, .table-modern tr, .table-modern td { display: block; width: 100%; }
        .table-modern tbody tr {
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            padding: .5rem .8rem;
            margin-bottom: .7rem;
            background: var(--surface-2);
        }
        .table-modern tbody td {
            border: 0;
            padding: .35rem 0;
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            text-align: right;
        }
        .table-modern tbody td::before {
            content: attr(data-label);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: var(--muted);
            text-align: left;
            flex: 0 0 auto;
        }
        .table-modern tbody td[data-label="Nama"] { font-weight: 650; }
        .table-modern tbody tr:hover { background: var(--surface-2); }
    }
</style>
@endpush

@section('content')
    {{-- Notifikasi keberhasilan penyimpanan --}}
    @if (session('sukses'))
        <div class="toast-sukses" role="status" id="notifikasiSukses">
            <span class="tanda" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            </span>
            <span class="pesan">{{ session('sukses') }}</span>
            <button type="button" class="tutup" aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    <section class="hero">
        <div class="hero-teks">
            <span class="pill">Satu fitur utama &middot; Pengeluaran</span>
            <h1>Uang jajan habis ke mana?<br><span>Catat dari sekarang.</span></h1>
            <p>
                Catat pengeluaran harianmu dalam hitungan detik, lalu lihat seluruh catatan
                pada daftar di bawah. Tanpa login, langsung pakai.
            </p>
        </div>

        <div class="ringkasan">
            <div class="stat">
                <span class="stat-label">Total Pengeluaran</span>
                <span class="stat-nilai uang">Rp {{ number_format((float) $total, 0, ',', '.') }}</span>
            </div>
            <div class="stat">
                <span class="stat-label">Jumlah Catatan</span>
                <span class="stat-nilai kecil">{{ $pengeluaran->count() }} catatan tersimpan</span>
            </div>
        </div>
    </section>

    <div class="tata-letak">
        {{-- ============ FORM PENCATATAN ============ --}}
        <div class="kolom-form">
            <div class="card-modern panel muncul">
                <div class="panel-kepala">
                    <div>
                        <h2 class="section-title">
                            <span class="section-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                            </span>
                            Catat Pengeluaran
                        </h2>
                        <p class="panel-sub">Isi data pengeluaran, lalu tekan tombol simpan.</p>
                    </div>
                </div>

                {{--
                    novalidate dipakai agar validasi Laravel (backend) menjadi acuan utama.
                    Tanpa ini, atribut HTML seperti required akan menghentikan pengiriman
                    form sehingga pengujian input tidak valid tidak dapat dilakukan.
                --}}
                <form action="{{ route('pengeluaran.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Pengeluaran <span class="wajib">*</span></label>
                        <input type="text" name="nama" id="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               placeholder="Contoh: Makan siang di kantin"
                               value="{{ old('nama') }}">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="field-hint">
                            <span>Maksimal 100 karakter.</span>
                            <span class="hitung" id="hitungNama">0/100</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">Kategori <span class="wajib">*</span></label>
                        <select name="kategori_id" id="kategori_id"
                                class="form-select @error('kategori_id') is-invalid @enderror">
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($kategori as $item)
                                <option value="{{ $item->id }}"
                                    @selected(old('kategori_id') == $item->id)>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nominal" class="form-label">Nominal <span class="wajib">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" inputmode="decimal" name="nominal" id="nominal"
                                   class="form-control @error('nominal') is-invalid @enderror"
                                   placeholder="25000"
                                   value="{{ old('nominal') }}">
                        </div>
                        @error('nominal')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="field-hint">
                            <span>Angka lebih besar dari 0.</span>
                            <span class="hitung" id="pratinjauNominal">&nbsp;</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tanggal" class="form-label">Tanggal <span class="wajib">*</span></label>
                        <input type="date" name="tanggal" id="tanggal"
                               class="form-control @error('tanggal') is-invalid @enderror"
                               value="{{ old('tanggal', now()->format('Y-m-d')) }}">
                        @error('tanggal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label">
                            Keterangan <span class="text-muted small fw-normal">(opsional)</span>
                        </label>
                        <textarea name="keterangan" id="keterangan" rows="2"
                                  class="form-control @error('keterangan') is-invalid @enderror"
                                  placeholder="Contoh: makan bersama teman">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="field-hint">
                            <span>Maksimal 255 karakter.</span>
                            <span class="hitung" id="hitungKeterangan">0/255</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-brand">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                            <path d="M17 21v-8H7v8M7 3v5h8"/>
                        </svg>
                        Simpan Pengeluaran
                    </button>
                </form>
            </div>
        </div>

        {{-- ============ DAFTAR PENGELUARAN ============ --}}
        <div class="card-modern panel muncul">
            <div class="panel-kepala">
                <div>
                    <h2 class="section-title">
                        <span class="section-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                        </span>
                        Daftar Pengeluaran
                    </h2>
                    <p class="panel-sub">Data diambil langsung dari database, terbaru di atas.</p>
                </div>

                <div class="cari-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-3.5-3.5"/>
                    </svg>
                    <input type="search" id="cari" class="form-control" placeholder="Cari nama, kategori..."
                           aria-label="Cari pengeluaran" autocomplete="off">
                </div>
            </div>

            <div class="tabel-wadah">
                <table class="table-modern" id="tabelPengeluaran">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 3.2rem;">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Kategori</th>
                            <th scope="col" class="text-end">Nominal</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengeluaran as $item)
                            <tr class="baris" data-kunci="{{ Str::lower($item->nama.' '.$item->kategori->nama.' '.($item->keterangan ?? '')) }}">
                                <td data-label="No" class="angka-no">{{ $loop->iteration }}</td>
                                <td data-label="Nama">{{ $item->nama }}</td>
                                <td data-label="Kategori">
                                    <span class="pill-kategori">{{ $item->kategori->nama }}</span>
                                </td>
                                <td data-label="Nominal" class="text-end uang">{{ $item->nominalRupiah() }}</td>
                                <td data-label="Tanggal" class="text-nowrap">{{ $item->tanggal->format('d/m/Y') }}</td>
                                <td data-label="Keterangan">
                                    @if ($item->keterangan)
                                        {{ $item->keterangan }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="kosong">
                                        <span class="kosong-ikon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 7h16v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"/>
                                                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M9 13h6"/>
                                            </svg>
                                        </span>
                                        <p class="mb-0">Belum ada catatan pengeluaran. Silakan isi form di samping.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 gap-2">
                <span class="tabel-info" id="infoTabel"></span>
                <span class="tabel-info">Total: <span class="uang">Rp {{ number_format((float) $total, 0, ',', '.') }}</span></span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // ---------- Penghitung karakter (informatif, tidak memblokir input) ----------
    (function () {
        function pasang(idInput, idHitung, batas) {
            var input = document.getElementById(idInput);
            var hitung = document.getElementById(idHitung);
            if (!input || !hitung) return;

            function perbarui() {
                var jumlah = Array.from(input.value).length;
                hitung.textContent = jumlah + '/' + batas;
                hitung.classList.toggle('lewat', jumlah > batas);
            }

            input.addEventListener('input', perbarui);
            perbarui();
        }

        pasang('nama', 'hitungNama', 100);
        pasang('keterangan', 'hitungKeterangan', 255);
    })();

    // ---------- Pratinjau nominal ----------
    (function () {
        var input = document.getElementById('nominal');
        var pratinjau = document.getElementById('pratinjauNominal');
        if (!input || !pratinjau) return;

        function angkaDari(teks) {
            var bersih = String(teks).trim().replace(/^rp\.?\s*/i, '');
            bersih = bersih.replace(/\.(?=\d{3}(\D|$))/g, '').replace(',', '.');
            if (bersih === '' || isNaN(Number(bersih))) return null;
            return Number(bersih);
        }

        function perbarui() {
            var nilai = angkaDari(input.value);

            if (nilai === null) {
                pratinjau.textContent = input.value.trim() === '' ? '\u00a0' : 'Belum berupa angka';
                pratinjau.classList.toggle('lewat', input.value.trim() !== '');
                return;
            }

            pratinjau.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(nilai);
            pratinjau.classList.toggle('lewat', nilai <= 0);
        }

        input.addEventListener('input', perbarui);
        perbarui();
    })();

    // ---------- Pencarian langsung pada daftar ----------
    (function () {
        var input = document.getElementById('cari');
        var tabel = document.getElementById('tabelPengeluaran');
        var info = document.getElementById('infoTabel');
        if (!input || !tabel || !info) return;

        var baris = Array.prototype.slice.call(tabel.querySelectorAll('tbody tr.baris'));

        function terapkan() {
            var kata = input.value.trim().toLowerCase();
            var tampil = 0;

            baris.forEach(function (tr) {
                var cocok = kata === '' || (tr.getAttribute('data-kunci') || '').indexOf(kata) !== -1;
                tr.style.display = cocok ? '' : 'none';
                if (cocok) tampil++;
            });

            if (baris.length === 0) {
                info.textContent = '';
            } else if (kata === '') {
                info.textContent = 'Menampilkan ' + baris.length + ' catatan';
            } else {
                info.textContent = tampil === 0
                    ? 'Tidak ada catatan yang cocok dengan "' + input.value.trim() + '"'
                    : 'Menampilkan ' + tampil + ' dari ' + baris.length + ' catatan';
            }
        }

        input.addEventListener('input', terapkan);
        terapkan();
    })();

    // ---------- Notifikasi sukses: bisa ditutup & hilang otomatis ----------
    (function () {
        var notif = document.getElementById('notifikasiSukses');
        if (!notif) return;

        function tutup() {
            notif.classList.add('pergi');
            window.setTimeout(function () { notif.remove(); }, 350);
        }

        var tombol = notif.querySelector('.tutup');
        if (tombol) tombol.addEventListener('click', tutup);

        window.setTimeout(function () {
            if (document.body.contains(notif)) tutup();
        }, 6000);
    })();
</script>
@endpush
