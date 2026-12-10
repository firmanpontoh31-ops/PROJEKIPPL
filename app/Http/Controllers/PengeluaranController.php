<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use App\Services\TransaksiValidationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengeluaranController extends Controller
{
    /**
     * Service validasi disuntikkan melalui constructor (dependency injection).
     */
    public function __construct(
        private readonly TransaksiValidationService $validationService
    ) {}

    /**
     * Menampilkan halaman utama: form pencatatan + daftar pengeluaran.
     */
    public function index(): View
    {
        $kategori = Kategori::query()
            ->where('jenis', Transaksi::JENIS_PENGELUARAN)
            ->orderBy('nama')
            ->get();

        $pengeluaran = Transaksi::query()
            ->pengeluaran()
            ->with('kategori')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $total = Transaksi::query()->pengeluaran()->sum('nominal');

        return view('pengeluaran.index', [
            'kategori' => $kategori,
            'pengeluaran' => $pengeluaran,
            'total' => $total,
        ]);
    }

    /**
     * Memvalidasi lalu menyimpan satu catatan pengeluaran.
     *
     * Jika validasi gagal, ValidationException otomatis mengembalikan
     * pengguna ke form beserta pesan kesalahan dan isian sebelumnya.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validationService->validatePengeluaran($request->all());

        Transaksi::create($data);

        return redirect()
            ->route('pengeluaran.index')
            ->with('sukses', 'Pengeluaran "'.$data['nama'].'" berhasil disimpan.');
    }
}
