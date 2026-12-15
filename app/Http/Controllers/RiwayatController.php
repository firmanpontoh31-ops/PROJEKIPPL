<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $jenis = $request->query('jenis');
        if (! in_array($jenis, ['pengeluaran', 'pemasukan'], true)) {
            $jenis = null;
        }

        $tanggalAwal = $this->tanggalValid($request->query('tanggal_awal'))
            ? $request->query('tanggal_awal')
            : null;
        $tanggalAkhir = $this->tanggalValid($request->query('tanggal_akhir'))
            ? $request->query('tanggal_akhir')
            : null;

        $riwayat = Transaksi::query()
            ->with('kategori')
            ->when($jenis, fn ($query) => $query->where('jenis_transaksi', $jenis))
            ->when($tanggalAwal, fn ($query) => $query->whereDate('tanggal', '>=', $tanggalAwal))
            ->when($tanggalAkhir, fn ($query) => $query->whereDate('tanggal', '<=', $tanggalAkhir))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('riwayat.index', [
            'riwayat' => $riwayat,
            'jenis' => $jenis,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
        ]);
    }

    protected function tanggalValid(mixed $tanggal): bool
    {
        if (! is_string($tanggal) || trim($tanggal) === '') {
            return false;
        }

        try {
            $hasil = Carbon::createFromFormat('Y-m-d', $tanggal);
        } catch (\Throwable) {
            return false;
        }

        return $hasil !== null && $hasil->format('Y-m-d') === $tanggal;
    }
}
