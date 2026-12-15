<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatTest extends TestCase
{
    use RefreshDatabase;

    private Kategori $kategoriPengeluaran;
    private Kategori $kategoriPemasukan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kategoriPengeluaran = Kategori::create([
            'nama' => 'Makanan dan Minuman',
            'jenis' => 'pengeluaran',
        ]);

        $this->kategoriPemasukan = Kategori::create([
            'nama' => 'Gaji',
            'jenis' => 'pemasukan',
        ]);
    }

    private function buatTransaksi(string $jenis, string $nama, string $tanggal, float $nominal = 25000): Transaksi
    {
        return Transaksi::create([
            'kategori_id' => $jenis === 'pemasukan'
                ? $this->kategoriPemasukan->id
                : $this->kategoriPengeluaran->id,
            'jenis_transaksi' => $jenis,
            'nama' => $nama,
            'nominal' => $nominal,
            'tanggal' => $tanggal,
            'keterangan' => null,
        ]);
    }

    public function test_halaman_riwayat_dapat_dibuka_tanpa_login(): void
    {
        $this->get('/riwayat')
            ->assertOk()
            ->assertSee('Riwayat Transaksi');
    }

    public function test_riwayat_kosong_menampilkan_pesan(): void
    {
        $this->get('/riwayat')
            ->assertOk()
            ->assertSee('Belum ada transaksi');
    }

    public function test_riwayat_berisi_pengeluaran(): void
    {
        $this->buatTransaksi('pengeluaran', 'Beli buku', '2026-12-10');

        $this->get('/riwayat')
            ->assertOk()
            ->assertSee('Beli buku')
            ->assertSee('Pengeluaran')
            ->assertSee('Rp 25.000');
    }

    public function test_riwayat_berisi_pemasukan(): void
    {
        $this->buatTransaksi('pemasukan', 'Gaji bulanan', '2026-12-10');

        $this->get('/riwayat')
            ->assertOk()
            ->assertSee('Gaji bulanan')
            ->assertSee('Pemasukan')
            ->assertSee('Rp 25.000');
    }

    public function test_riwayat_berisi_keduanya(): void
    {
        $this->buatTransaksi('pengeluaran', 'Beli buku', '2026-12-10');
        $this->buatTransaksi('pemasukan', 'Gaji bulanan', '2026-12-09');

        $response = $this->get('/riwayat');

        $response->assertOk()
            ->assertSee('Beli buku')
            ->assertSee('Gaji bulanan');
    }

    public function test_urutan_terbaru_di_atas(): void
    {
        $this->buatTransaksi('pengeluaran', 'Transaksi lama', '2026-12-01');
        $this->buatTransaksi('pengeluaran', 'Transaksi baru', '2026-12-10');

        $this->get('/riwayat')
            ->assertOk()
            ->assertSeeInOrder(['Transaksi baru', 'Transaksi lama']);
    }

    public function test_filter_jenis_pengeluaran(): void
    {
        $this->buatTransaksi('pengeluaran', 'Beli buku', '2026-12-10');
        $this->buatTransaksi('pemasukan', 'Gaji bulanan', '2026-12-09');

        $this->get('/riwayat?jenis=pengeluaran')
            ->assertOk()
            ->assertSee('Beli buku')
            ->assertDontSee('Gaji bulanan');
    }

    public function test_filter_jenis_pemasukan(): void
    {
        $this->buatTransaksi('pengeluaran', 'Beli buku', '2026-12-10');
        $this->buatTransaksi('pemasukan', 'Gaji bulanan', '2026-12-09');

        $this->get('/riwayat?jenis=pemasukan')
            ->assertOk()
            ->assertSee('Gaji bulanan')
            ->assertDontSee('Beli buku');
    }

    public function test_filter_tanggal(): void
    {
        $this->buatTransaksi('pengeluaran', 'Transaksi awal', '2026-12-01');
        $this->buatTransaksi('pengeluaran', 'Transaksi akhir', '2026-12-10');

        $this->get('/riwayat?tanggal_awal=2026-12-05&tanggal_akhir=2026-12-15')
            ->assertOk()
            ->assertSee('Transaksi akhir')
            ->assertDontSee('Transaksi awal');
    }

    public function test_pagination_15_per_halaman(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            $this->buatTransaksi('pengeluaran', 'Transaksi '.$i, '2026-12-10');
        }

        $halamanPertama = $this->get('/riwayat');
        $halamanPertama->assertOk();
        $this->assertCount(15, $halamanPertama->viewData('riwayat'));

        $halamanKedua = $this->get('/riwayat?page=2');
        $halamanKedua->assertOk();
        $this->assertCount(1, $halamanKedua->viewData('riwayat'));
    }

    public function test_filter_tetap_terbawa_saat_pagination(): void
    {
        for ($i = 1; $i <= 16; $i++) {
            $this->buatTransaksi('pengeluaran', 'Pengeluaran '.$i, '2026-12-10');
        }
        $this->buatTransaksi('pemasukan', 'Pemasukan tambahan', '2026-12-09');

        $response = $this->get('/riwayat?jenis=pengeluaran&page=2');

        $response->assertOk();
        $this->assertCount(1, $response->viewData('riwayat'));
        $response->assertSee('Pengeluaran 1');
    }
}
