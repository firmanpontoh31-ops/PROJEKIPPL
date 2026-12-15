<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use App\Services\TransaksiValidationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemasukanController extends Controller
{
    public function __construct(
        private readonly TransaksiValidationService $validationService
    ) {}

    public function index(): View
    {
        $kategori = Kategori::query()
            ->where('jenis', 'pemasukan')
            ->orderBy('nama')
            ->get();

        $pemasukan = Transaksi::query()
            ->pemasukan()
            ->with('kategori')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        $total = Transaksi::query()->pemasukan()->sum('nominal');

        return view('pemasukan.index', [
            'kategori' => $kategori,
            'pemasukan' => $pemasukan,
            'total' => $total,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validationService->validatePemasukan($request->all());

        Transaksi::create($data);

        return redirect()
            ->route('pemasukan.index')
            ->with('sukses', 'Pemasukan "'.$data['nama'].'" berhasil disimpan.');
    }
}
