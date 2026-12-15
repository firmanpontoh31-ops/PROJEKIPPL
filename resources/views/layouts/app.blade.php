<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#4f46e5">
    <title>@yield('title', 'CatatUang')</title>

    {{-- Skrip tema dijalankan lebih dulu agar halaman tidak berkedip saat mode gelap aktif. --}}
    <script>
        (function () {
            try {
                var tersimpan = localStorage.getItem('catatuang-tema');
                var gelap = tersimpan
                    ? tersimpan === 'gelap'
                    : window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.setAttribute('data-theme', gelap ? 'dark' : 'light');
            } catch (e) {}
        })();
    </script>

    {{-- Bootstrap 5 dimuat dari CDN agar tidak bergantung pada file build lokal. --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        /* ==========================================================
           Token desain: satu tempat untuk warna, bayangan, dan radius.
           Mode gelap cukup mengganti nilai variabel di bawah ini.
           ========================================================== */
        :root {
            color-scheme: light;
            --bg: #f3f5fb;
            --bg-glow-1: rgba(79, 70, 229, .18);
            --bg-glow-2: rgba(6, 182, 212, .16);
            --surface: #ffffff;
            --surface-2: #f7f9fd;
            --text: #0f172a;
            --text-soft: #475569;
            --muted: #7b8aa3;
            --line: #e4e9f4;
            --brand: #4f46e5;
            --brand-2: #0ea5e9;
            --brand-soft: rgba(79, 70, 229, .10);
            --success: #0f9d76;
            --danger: #e04848;
            --ring: rgba(79, 70, 229, .22);
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, .05), 0 10px 26px -16px rgba(15, 23, 42, .28);
            --shadow-lg: 0 30px 70px -34px rgba(15, 23, 42, .45);
            --radius: 20px;
            --radius-sm: 12px;
        }

        html[data-theme="dark"] {
            color-scheme: dark;
            --bg: #080d1a;
            --bg-glow-1: rgba(99, 102, 241, .22);
            --bg-glow-2: rgba(14, 165, 233, .16);
            --surface: #101a2e;
            --surface-2: #0b1424;
            --text: #e9eefb;
            --text-soft: #b3c0d8;
            --muted: #8695b0;
            --line: #1e2942;
            --brand: #8b93ff;
            --brand-2: #38bdf8;
            --brand-soft: rgba(139, 147, 255, .14);
            --success: #34d399;
            --danger: #fb7185;
            --ring: rgba(139, 147, 255, .35);
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, .5), 0 14px 34px -18px rgba(0, 0, 0, .75);
            --shadow-lg: 0 34px 80px -40px rgba(0, 0, 0, .9);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            min-height: 100vh;
            background-color: var(--bg);
            background-image:
                radial-gradient(60rem 30rem at 12% -8%, var(--bg-glow-1), transparent 60%),
                radial-gradient(50rem 26rem at 92% 4%, var(--bg-glow-2), transparent 62%);
            background-attachment: fixed;
            color: var(--text);
            font-family: "Segoe UI Variable Text", "Segoe UI", system-ui, -apple-system, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4 { letter-spacing: -.02em; }

        a { color: var(--brand); }

        /* Lompat ke konten untuk pengguna keyboard. */
        .skip-link {
            position: fixed;
            top: -100px;
            left: 1rem;
            z-index: 2000;
            padding: .6rem 1rem;
            border-radius: 10px;
            background: var(--brand);
            color: #fff;
            text-decoration: none;
        }
        .skip-link:focus { top: 1rem; }

        /* ==========================================================
           TOPBAR
           position: sticky menjaga topbar menempel di atas layar saat
           halaman di-scroll, tanpa menggeser isi halaman.
           ========================================================== */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            border-bottom: 1px solid transparent;
            /* Nilai pertama dipakai browser lama, color-mix dipakai browser modern. */
            background: var(--surface);
            background: color-mix(in srgb, var(--surface) 72%, transparent);
            backdrop-filter: blur(18px) saturate(160%);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            transition: border-color .25s ease, box-shadow .25s ease, background-color .25s ease;
        }

        .topbar.is-scrolled {
            border-bottom-color: var(--line);
            box-shadow: 0 12px 30px -22px rgba(15, 23, 42, .55);
        }

        .topbar-inner {
            max-width: 1180px;
            margin: 0 auto;
            padding: .7rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            text-decoration: none;
            color: var(--text);
            min-width: 0;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            border-radius: 13px;
            display: grid;
            place-items: center;
            color: #fff;
            background: linear-gradient(140deg, var(--brand), var(--brand-2));
            box-shadow: 0 10px 22px -12px var(--brand);
        }
        .brand-mark svg { width: 22px; height: 22px; }

        .brand-text { display: flex; flex-direction: column; line-height: 1.15; min-width: 0; }
        .brand-text strong { font-size: 1.06rem; font-weight: 700; letter-spacing: -.02em; }
        .brand-text small { font-size: .74rem; color: var(--muted); white-space: nowrap; }

        .topbar-actions { display: flex; align-items: center; gap: .55rem; }

        .topbar-nav { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem; }
        .topbar-nav a {
            padding: .38rem .7rem;
            border-radius: 999px;
            text-decoration: none;
            color: var(--text-soft);
            font-size: .82rem;
            font-weight: 600;
            transition: color .16s ease, background-color .16s ease;
        }
        .topbar-nav a:hover { color: var(--brand); background: var(--brand-soft); }
        .topbar-nav a.aktif { color: #fff; background: linear-gradient(135deg, var(--brand), var(--brand-2)); }

        .chip-tugas {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .38rem .7rem;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: var(--surface-2);
            color: var(--text-soft);
            font-size: .76rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .chip-tugas .dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--success);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--success) 22%, transparent);
        }

        .icon-btn {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            border: 1px solid var(--line);
            background: var(--surface);
            color: var(--text-soft);
            cursor: pointer;
            transition: transform .18s ease, color .18s ease, border-color .18s ease, background-color .18s ease;
        }
        .icon-btn:hover { color: var(--brand); border-color: color-mix(in srgb, var(--brand) 45%, var(--line)); transform: translateY(-1px); }
        .icon-btn:focus-visible { outline: 3px solid var(--ring); outline-offset: 2px; }
        .icon-btn svg { width: 19px; height: 19px; }
        html[data-theme="dark"] .icon-btn .ikon-matahari { display: none; }
        html[data-theme="light"] .icon-btn .ikon-bulan { display: none; }

        /* ==========================================================
           HALAMAN
           ========================================================== */
        .page {
            flex: 1 0 auto;
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 2.2rem 1.25rem 3rem;
        }

        .card-modern {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: .65rem;
            font-size: 1.02rem;
            font-weight: 700;
            margin: 0;
            color: var(--text);
        }

        .section-icon {
            width: 34px; height: 34px;
            border-radius: 10px;
            display: grid; place-items: center;
            background: var(--brand-soft);
            color: var(--brand);
            flex: 0 0 auto;
        }
        .section-icon svg { width: 18px; height: 18px; }

        /* ---------- Formulir ---------- */
        .form-label {
            font-size: .82rem;
            font-weight: 600;
            color: var(--text-soft);
            margin-bottom: .4rem;
        }
        .wajib { color: var(--danger); }

        .form-control,
        .form-select {
            border-radius: var(--radius-sm);
            border: 1px solid var(--line);
            background-color: var(--surface-2);
            color: var(--text);
            padding: .62rem .85rem;
            font-size: .93rem;
            transition: border-color .16s ease, box-shadow .16s ease, background-color .16s ease;
        }
        .form-control::placeholder { color: var(--muted); opacity: .85; }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand);
            background-color: var(--surface);
            color: var(--text);
            box-shadow: 0 0 0 4px var(--ring);
        }
        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 4px color-mix(in srgb, var(--danger) 18%, transparent);
        }
        .invalid-feedback { font-size: .78rem; color: var(--danger); }

        .input-group-text {
            border-radius: var(--radius-sm) 0 0 var(--radius-sm);
            border: 1px solid var(--line);
            border-right: 0;
            background: var(--surface-2);
            color: var(--muted);
            font-weight: 600;
            font-size: .88rem;
        }
        .input-group > .form-control { border-radius: 0 var(--radius-sm) var(--radius-sm) 0; }

        .field-hint {
            display: flex;
            justify-content: space-between;
            gap: .5rem;
            margin-top: .35rem;
            font-size: .75rem;
            color: var(--muted);
        }
        .field-hint .hitung { font-variant-numeric: tabular-nums; transition: color .16s ease; }
        .field-hint .hitung.lewat { color: var(--danger); font-weight: 600; }

        .btn-brand {
            border: 0;
            border-radius: var(--radius-sm);
            padding: .75rem 1.1rem;
            font-weight: 650;
            font-size: .95rem;
            color: #fff;
            width: 100%;
            background: linear-gradient(135deg, var(--brand), var(--brand-2));
            box-shadow: 0 14px 30px -14px color-mix(in srgb, var(--brand) 70%, transparent);
            transition: transform .16s ease, box-shadow .16s ease, filter .16s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
        }
        .btn-brand:hover { transform: translateY(-1px); filter: brightness(1.05); box-shadow: 0 18px 36px -16px color-mix(in srgb, var(--brand) 80%, transparent); }
        .btn-brand:active { transform: translateY(0); }
        .btn-brand:focus-visible { outline: 3px solid var(--ring); outline-offset: 2px; }
        .btn-brand svg { width: 18px; height: 18px; }

        /* ---------- Tabel ---------- */
        .table-modern {
            width: 100%;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
            font-size: .9rem;
            color: var(--text);
        }
        .table-modern thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: var(--surface-2);
            color: var(--muted);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            padding: .7rem .85rem;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }
        .table-modern tbody td {
            padding: .82rem .85rem;
            border-bottom: 1px solid var(--line);
            vertical-align: middle;
        }
        .table-modern tbody tr:last-child td { border-bottom: 0; }
        .table-modern tbody tr { transition: background-color .16s ease; }
        .table-modern tbody tr:hover { background: color-mix(in srgb, var(--brand) 5%, transparent); }
        .table-modern tbody tr.baru { animation: baris-masuk .45s ease both; }

        @keyframes baris-masuk {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: none; }
        }

        .uang {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
            font-weight: 650;
            color: var(--text);
        }

        .pill-kategori {
            display: inline-block;
            padding: .22rem .6rem;
            border-radius: 999px;
            font-size: .76rem;
            font-weight: 600;
            background: var(--brand-soft);
            color: var(--brand);
            border: 1px solid color-mix(in srgb, var(--brand) 22%, transparent);
            white-space: nowrap;
        }

        .angka-no {
            font-variant-numeric: tabular-nums;
            color: var(--muted);
            font-size: .82rem;
        }

        .cari-box { position: relative; flex: 1 1 220px; max-width: 320px; }
        .cari-box svg {
            position: absolute; left: .8rem; top: 50%; transform: translateY(-50%);
            width: 16px; height: 16px; color: var(--muted); pointer-events: none;
        }
        .cari-box .form-control { padding-left: 2.35rem; }

        .kosong {
            padding: 3rem 1rem;
            text-align: center;
            color: var(--muted);
        }
        .kosong-ikon {
            width: 56px; height: 56px;
            margin: 0 auto .85rem;
            border-radius: 18px;
            display: grid; place-items: center;
            background: var(--brand-soft);
            color: var(--brand);
        }
        .kosong-ikon svg { width: 26px; height: 26px; }

        /* ---------- Notifikasi ---------- */
        .toast-sukses {
            display: flex;
            align-items: center;
            gap: .75rem;
            border: 1px solid color-mix(in srgb, var(--success) 35%, var(--line));
            background: color-mix(in srgb, var(--success) 10%, var(--surface));
            color: var(--text);
            border-radius: var(--radius-sm);
            padding: .85rem 1rem;
            margin-bottom: 1.25rem;
            animation: turun .4s ease both;
        }
        .toast-sukses .tanda {
            width: 30px; height: 30px; flex: 0 0 auto;
            border-radius: 50%;
            display: grid; place-items: center;
            background: var(--success);
            color: #fff;
        }
        .toast-sukses .tanda svg { width: 16px; height: 16px; }
        .toast-sukses .pesan { flex: 1 1 auto; font-size: .9rem; font-weight: 550; }
        .toast-sukses .tutup {
            border: 0; background: transparent; color: var(--muted);
            font-size: 1.2rem; line-height: 1; cursor: pointer; padding: 0 .15rem;
        }
        .toast-sukses .tutup:hover { color: var(--text); }
        .toast-sukses.pergi { animation: hilang .35s ease forwards; }

        @keyframes turun { from { opacity: 0; transform: translateY(-8px); } to { opacity: 1; transform: none; } }
        @keyframes hilang { to { opacity: 0; transform: translateY(-8px); margin-bottom: 0; } }

        /* ---------- Footer ---------- */
        .footer {
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: .78rem;
            padding: 1.25rem;
            text-align: center;
            background: color-mix(in srgb, var(--surface) 55%, transparent);
        }

        /* ---------- Penyesuaian mode gelap untuk kelas bawaan Bootstrap ---------- */
        html[data-theme="dark"] .text-muted { color: var(--muted) !important; }
        html[data-theme="dark"] .form-select option { background: var(--surface); color: var(--text); }
        html[data-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator { filter: invert(.75); }

        /* ---------- Scrollbar tipis ---------- */
        .tabel-wadah::-webkit-scrollbar { width: 10px; height: 10px; }
        .tabel-wadah::-webkit-scrollbar-thumb {
            background: color-mix(in srgb, var(--muted) 40%, transparent);
            border-radius: 999px;
            border: 3px solid var(--surface);
        }
        .tabel-wadah::-webkit-scrollbar-track { background: transparent; }

        /* ---------- Animasi masuk ---------- */
        .muncul { opacity: 0; transform: translateY(10px); }
        .muncul.tampil { opacity: 1; transform: none; transition: opacity .5s ease, transform .5s ease; }

        @media (prefers-reduced-motion: reduce) {
            * { animation-duration: .001ms !important; transition-duration: .001ms !important; }
            html { scroll-behavior: auto; }
            .muncul { opacity: 1; transform: none; }
        }

        /* ---------- Layar kecil ---------- */
        @media (max-width: 991.98px) {
            .page { padding-top: 1.5rem; }
        }
        @media (max-width: 575.98px) {
            .topbar-inner { padding: .6rem .9rem; }
            .brand-text small { display: none; }
            .chip-tugas { display: none; }
            .page { padding: 1.25rem .9rem 2.5rem; }
        }
    </style>

    @stack('styles')
</head>
<body>
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>

    {{-- Topbar menempel di atas saat di-scroll dan tidak menggeser isi halaman. --}}
    <header class="topbar" id="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('pengeluaran.index') }}" aria-label="CatatUang, kembali ke halaman utama">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 7.5A2.5 2.5 0 0 1 5.5 5H18a2 2 0 0 1 2 2v1.5"/>
                        <path d="M3 7.5V17a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-6.5a2 2 0 0 0-2-2H5.5"/>
                        <circle cx="16.5" cy="13.5" r="1.2" fill="currentColor" stroke="none"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <strong>CatatUang</strong>
                    <small>Pencatatan pengeluaran mahasiswa</small>
                </span>
            </a>

            <nav class="topbar-nav" aria-label="Navigasi utama">
                <a href="{{ route('pengeluaran.index') }}" class="{{ request()->routeIs('pengeluaran.*') ? 'aktif' : '' }}">Pengeluaran</a>
                <a href="{{ route('pemasukan.index') }}" class="{{ request()->routeIs('pemasukan.*') ? 'aktif' : '' }}">Pemasukan</a>
                <a href="{{ route('riwayat.index') }}" class="{{ request()->routeIs('riwayat.*') ? 'aktif' : '' }}">Riwayat</a>
            </nav>

            <div class="topbar-actions">
                <span class="chip-tugas"><span class="dot" aria-hidden="true"></span> Tugas 1</span>

                <button type="button" class="icon-btn" id="tombolTema" aria-label="Ganti tema terang atau gelap" title="Ganti tema">
                    <svg class="ikon-matahari" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
                    </svg>
                    <svg class="ikon-bulan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.8A8.5 8.5 0 1 1 11.2 3a6.5 6.5 0 0 0 9.8 9.8Z"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main class="page" id="konten">
        @yield('content')
    </main>

    <footer class="footer">
        CatatUang &mdash; Tugas 1, mata kuliah Implementasi dan Pengujian Perangkat Lunak.
        Gunakan data demonstrasi, jangan memasukkan data keuangan pribadi yang sensitif.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        // ---------- Tema terang / gelap ----------
        (function () {
            var akar = document.documentElement;
            var tombol = document.getElementById('tombolTema');
            if (!tombol) return;

            tombol.addEventListener('click', function () {
                var gelapSekarang = akar.getAttribute('data-theme') === 'dark';
                var temaBaru = gelapSekarang ? 'light' : 'dark';
                akar.setAttribute('data-theme', temaBaru);

                try { localStorage.setItem('catatuang-tema', temaBaru === 'dark' ? 'gelap' : 'terang'); } catch (e) {}

                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', temaBaru === 'dark' ? '#080d1a' : '#4f46e5');
            });
        })();

        // ---------- Bayangan topbar saat halaman di-scroll ----------
        (function () {
            var topbar = document.getElementById('topbar');
            if (!topbar) return;

            var sedangMenunggu = false;

            function perbarui() {
                topbar.classList.toggle('is-scrolled', window.scrollY > 8);
                sedangMenunggu = false;
            }

            window.addEventListener('scroll', function () {
                if (sedangMenunggu) return;
                sedangMenunggu = true;
                window.requestAnimationFrame(perbarui);
            }, { passive: true });

            perbarui();
        })();

        // ---------- Animasi muncul untuk kartu ----------
        (function () {
            var elemen = document.querySelectorAll('.muncul');
            if (!elemen.length) return;

            if (!('IntersectionObserver' in window)) {
                elemen.forEach(function (el) { el.classList.add('tampil'); });
                return;
            }

            var pengamat = new IntersectionObserver(function (daftar) {
                daftar.forEach(function (item) {
                    if (!item.isIntersecting) return;
                    item.target.classList.add('tampil');
                    pengamat.unobserve(item.target);
                });
            }, { threshold: 0.08 });

            elemen.forEach(function (el, i) {
                el.style.transitionDelay = Math.min(i * 70, 280) + 'ms';
                pengamat.observe(el);
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
