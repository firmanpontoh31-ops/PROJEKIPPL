@extends('layouts.app')

@section('title', 'CatatUang — Riwayat Transaksi')

@push('styles')
<style>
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
    .panel { padding: 1.4rem; }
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
    .filter-bar {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: .75rem;
        align-items: end;
        margin-bottom: 1.15rem;
    }
    .filter-bar .aksi {
        display: flex;
        gap: .5rem;
    }
    @media (max-width: 991.98px) {
        .filter-bar { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 575.98px) {
        .filter-bar { grid-template-columns: minmax(0, 1fr); }
    }
    .tabel-wadah { max-height: 560px; overflow: auto; border-radius: var(--radius-sm); border: 1px solid var(--line); }
    .tabel-info {
        font-size: .76rem;
        color: var(--muted);
        min-height: 1.1em;
    }
    .badge-jenis {
        display: inline-block;
        padding: .22rem .6rem;
        border-radius: 999px;
        font-size: .76rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-jenis.pemasukan {
        background: color-mix(in srgb, var(--success) 14%, transparent);
        color: var(--success);
        border: 1px solid color-mix(in srgb, var(--success) 28%, transparent);
    }
    .badge-jenis.pengeluaran {
        background: color-mix(in srgb, var(--danger) 14%, transparent);
        color: var(--danger);
        border: 1px solid color-mix(in srgb, var(--danger) 28%, transparent);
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
    <section class="hero">
        <div class="hero-teks">
            <span class="pill">Riwayat transaksi</span>
            <h1>Semua transaksi<br><span>dalam satu tempat.</span></h1>
            <p>
                Lihat gabungan pemasukan dan pengeluaran, urut dari yang terbaru.
                Gunakan filter untuk mempersempit pencarian.
            </p>
        </div>
    </section>

    <div class="card-modern panel muncul">
        <div class="panel-kepala">
            <div>
                <h2 class="section-title">
                    <span class="section-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                        </svg>
                    </span>
                    Riwayat Transaksi
                </h2>
                <p class="panel-sub">Data diambil langsung dari database, terbaru di atas.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('riwayat.index') }}" class="filter-bar">
            <div>
                <label for="jenis" class="form-label">Jenis</label>
                <select name="jenis" id="jenis" class="form-select">
                    <option value="" @selected($jenis === null)>Semua transaksi</option>
                    <option value="pemasukan" @selected($jenis === 'pemasukan')>Pemasukan</option>
                    <option value="pengeluaran" @selected($jenis === 'pengeluaran')>Pengeluaran</option>
                </select>
            </div>
            <div>
                <label for="tanggal_awal" class="form-label">Dari tanggal</label>
                <input type="date" name="tanggal_awal" id="tanggal_awal" class="form-control" value="{{ $tanggalAwal }}">
            </div>
            <div>
                <label for="tanggal_akhir" class="form-label">Sampai tanggal</label>
                <input type="date" name="tanggal_akhir" id="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}">
            </div>
            <div class="aksi">
                <button type="submit" class="btn-brand">Terapkan</button>
                <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        @if ($riwayat->isEmpty())
            <div class="kosong">
                <span class="kosong-ikon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 7h16v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"/>
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M9 13h6"/>
                    </svg>
                </span>
                @if ($jenis || $tanggalAwal || $tanggalAkhir)
                    <p class="mb-0">Tidak ada transaksi yang sesuai filter.</p>
                @else
                    <p class="mb-0">Belum ada transaksi. Belum ada riwayat transaksi yang tersimpan.</p>
                @endif
            </div>
        @else
            <div class="tabel-wadah">
                <table class="table-modern" id="tabelRiwayat">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 3.2rem;">No</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Jenis</th>
                            <th scope="col" class="text-end">Nominal</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $item)
                            <tr class="baris">
                                <td data-label="No" class="angka-no">{{ $riwayat->firstItem() + $loop->index }}</td>
                                <td data-label="Nama">{{ $item->nama }}</td>
                                <td data-label="Kategori">
                                    <span class="pill-kategori">{{ $item->kategori->nama }}</span>
                                </td>
                                <td data-label="Jenis">
                                    <span class="badge-jenis {{ $item->jenis_transaksi }}">{{ ucfirst($item->jenis_transaksi) }}</span>
                                </td>
                                <td data-label="Nominal" class="text-end uang {{ $item->jenis_transaksi === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                    {{ $item->jenis_transaksi === 'pemasukan' ? '+' : '-' }} {{ $item->nominalRupiah() }}
                                </td>
                                <td data-label="Tanggal" class="text-nowrap">{{ $item->tanggal->format('d/m/Y') }}</td>
                                <td data-label="Keterangan">
                                    @if ($item->keterangan)
                                        {{ $item->keterangan }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3 gap-2 flex-wrap">
                <span class="tabel-info">
                    Menampilkan {{ $riwayat->firstItem() }}-{{ $riwayat->lastItem() }} dari {{ $riwayat->total() }} transaksi
                </span>
                <div>
                    {{ $riwayat->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection