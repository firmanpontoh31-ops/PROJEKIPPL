<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengeluaranTest extends TestCase
{
    use RefreshDatabase;

    private Kategori $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        // Data kategori contoh untuk pengujian.
        $this->kategori = Kategori::create([
            'nama' => 'Makanan dan Minuman',
            'jenis' => 'pengeluaran',
        ]);
    }

    private function dataValid(array $override = []): array
    {
        return array_merge([
            'nama' => 'Makan siang',
            'kategori_id' => $this->kategori->id,
            'nominal' => '25000',
            'tanggal' => '2026-12-10',
            'keterangan' => 'Makan di kantin',
        ], $override);
    }

    public function test_halaman_utama_dapat_dibuka_tanpa_login(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('CatatUang');
        $response->assertSee('Catat Pengeluaran');
        $response->assertSee('Daftar Pengeluaran');
    }

    public function test_daftar_kosong_menampilkan_pesan_belum_ada_catatan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada catatan pengeluaran');
    }

    public function test_pengeluaran_valid_tersimpan_dan_tampil_di_daftar(): void
    {
        $response = $this->post('/pengeluaran', $this->dataValid());

        $response->assertRedirect(route('pengeluaran.index'));
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('transaksi', [
            'nama' => 'Makan siang',
            'kategori_id' => $this->kategori->id,
            'jenis_transaksi' => 'pengeluaran',
            'nominal' => 25000,
            'keterangan' => 'Makan di kantin',
        ]);

        // Tanggal diperiksa lewat model agar tidak bergantung pada driver
        // database (MySQL menyimpan date, SQLite menyimpan datetime).
        $this->assertSame('2026-12-10', Transaksi::first()->tanggal->format('Y-m-d'));

        // Data benar-benar dibaca dari database saat halaman ditampilkan.
        $this->get('/')
            ->assertOk()
            ->assertSee('Makan siang')
            ->assertSee('Rp 25.000');
    }

    public function test_keterangan_opsional_boleh_kosong(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['keterangan' => '']))
            ->assertRedirect(route('pengeluaran.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('transaksi', [
            'nama' => 'Makan siang',
            'keterangan' => null,
        ]);
    }

    public function test_nama_wajib_diisi(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['nama' => '   ']))
            ->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_nama_100_karakter_diterima(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['nama' => str_repeat('a', 100)]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('transaksi', 1);
    }

    public function test_nama_101_karakter_ditolak(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['nama' => str_repeat('a', 101)]))
            ->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_nominal_nol_ditolak(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['nominal' => '0']))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_nominal_negatif_ditolak(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['nominal' => '-5000']))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_nominal_bukan_angka_ditolak(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['nominal' => 'seribu']))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_kategori_kosong_ditolak(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['kategori_id' => '']))
            ->assertSessionHasErrors('kategori_id');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_kategori_tidak_ada_ditolak(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['kategori_id' => 9999]))
            ->assertSessionHasErrors('kategori_id');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_kategori_pemasukan_tidak_boleh_dipakai_untuk_pengeluaran(): void
    {
        $kategoriPemasukan = Kategori::create([
            'nama' => 'Beasiswa',
            'jenis' => 'pemasukan',
        ]);

        $this->post('/pengeluaran', $this->dataValid(['kategori_id' => $kategoriPemasukan->id]))
            ->assertSessionHasErrors('kategori_id');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_tanggal_wajib_diisi_dan_harus_valid(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['tanggal' => '']))
            ->assertSessionHasErrors('tanggal');

        $this->post('/pengeluaran', $this->dataValid(['tanggal' => '2026-02-31']))
            ->assertSessionHasErrors('tanggal');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_keterangan_lebih_dari_255_karakter_ditolak(): void
    {
        $this->post('/pengeluaran', $this->dataValid(['keterangan' => str_repeat('x', 256)]))
            ->assertSessionHasErrors('keterangan');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_tampilan_memuat_kategori_dari_database(): void
    {
        $this->get('/')->assertSee('Makanan dan Minuman');
    }
}
