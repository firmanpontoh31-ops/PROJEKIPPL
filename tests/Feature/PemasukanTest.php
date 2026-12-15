<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemasukanTest extends TestCase
{
    use RefreshDatabase;

    private Kategori $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kategori = Kategori::create([
            'nama' => 'Gaji',
            'jenis' => 'pemasukan',
        ]);
    }

    private function dataValid(array $override = []): array
    {
        return array_merge([
            'nama' => 'Gaji bulanan',
            'kategori_id' => $this->kategori->id,
            'nominal' => '25000',
            'tanggal' => '2026-12-10',
            'keterangan' => 'Transfer dari kantor',
        ], $override);
    }

    public function test_halaman_pemasukan_dapat_dibuka_tanpa_login(): void
    {
        $response = $this->get('/pemasukan');

        $response->assertOk();
        $response->assertSee('CatatUang');
        $response->assertSee('Catat Pemasukan');
        $response->assertSee('Daftar Pemasukan');
    }

    public function test_daftar_kosong_menampilkan_pesan_belum_ada_catatan(): void
    {
        $this->get('/pemasukan')
            ->assertOk()
            ->assertSee('Belum ada catatan pemasukan');
    }

    public function test_pemasukan_valid_tersimpan_dan_tampil_di_daftar(): void
    {
        $response = $this->post('/pemasukan', $this->dataValid());

        $response->assertRedirect(route('pemasukan.index'));
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('transaksi', [
            'nama' => 'Gaji bulanan',
            'kategori_id' => $this->kategori->id,
            'jenis_transaksi' => 'pemasukan',
            'nominal' => 25000,
            'keterangan' => 'Transfer dari kantor',
        ]);

        $this->assertSame('2026-12-10', Transaksi::first()->tanggal->format('Y-m-d'));

        $this->get('/pemasukan')
            ->assertOk()
            ->assertSee('Gaji bulanan')
            ->assertSee('Rp 25.000');
    }

    public function test_keterangan_opsional_boleh_kosong(): void
    {
        $this->post('/pemasukan', $this->dataValid(['keterangan' => '']))
            ->assertRedirect(route('pemasukan.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('transaksi', [
            'nama' => 'Gaji bulanan',
            'keterangan' => null,
        ]);
    }

    public function test_nama_wajib_diisi(): void
    {
        $this->post('/pemasukan', $this->dataValid(['nama' => '   ']))
            ->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_nama_99_karakter_diterima(): void
    {
        $this->post('/pemasukan', $this->dataValid(['nama' => str_repeat('a', 99)]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('transaksi', 1);
    }

    public function test_nama_100_karakter_diterima(): void
    {
        $this->post('/pemasukan', $this->dataValid(['nama' => str_repeat('a', 100)]))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('transaksi', 1);
    }

    public function test_nama_101_karakter_ditolak(): void
    {
        $this->post('/pemasukan', $this->dataValid(['nama' => str_repeat('a', 101)]))
            ->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_nominal_nol_ditolak(): void
    {
        $this->post('/pemasukan', $this->dataValid(['nominal' => '0']))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_nominal_negatif_ditolak(): void
    {
        $this->post('/pemasukan', $this->dataValid(['nominal' => '-5000']))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_nominal_bukan_angka_ditolak(): void
    {
        $this->post('/pemasukan', $this->dataValid(['nominal' => 'seribu']))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_kategori_kosong_ditolak(): void
    {
        $this->post('/pemasukan', $this->dataValid(['kategori_id' => '']))
            ->assertSessionHasErrors('kategori_id');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_kategori_tidak_ada_ditolak(): void
    {
        $this->post('/pemasukan', $this->dataValid(['kategori_id' => 9999]))
            ->assertSessionHasErrors('kategori_id');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_kategori_pengeluaran_tidak_boleh_dipakai_untuk_pemasukan(): void
    {
        $kategoriPengeluaran = Kategori::create([
            'nama' => 'Makanan dan Minuman',
            'jenis' => 'pengeluaran',
        ]);

        $this->post('/pemasukan', $this->dataValid(['kategori_id' => $kategoriPengeluaran->id]))
            ->assertSessionHasErrors('kategori_id');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_tanggal_wajib_diisi_dan_harus_valid(): void
    {
        $this->post('/pemasukan', $this->dataValid(['tanggal' => '']))
            ->assertSessionHasErrors('tanggal');

        $this->post('/pemasukan', $this->dataValid(['tanggal' => '2026-02-31']))
            ->assertSessionHasErrors('tanggal');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_keterangan_lebih_dari_255_karakter_ditolak(): void
    {
        $this->post('/pemasukan', $this->dataValid(['keterangan' => str_repeat('x', 256)]))
            ->assertSessionHasErrors('keterangan');

        $this->assertDatabaseCount('transaksi', 0);
    }

    public function test_tampilan_memuat_kategori_dari_database(): void
    {
        $this->get('/pemasukan')->assertSee('Gaji');
    }
}
