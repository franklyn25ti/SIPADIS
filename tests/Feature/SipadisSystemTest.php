<?php

namespace Tests\Feature;

use App\Models\BiayaOperasional;
use App\Models\HargaBeli;
use App\Models\HasilTimbangPks;
use App\Models\PasokanTbs;
use App\Models\PembayaranPetani;
use App\Models\PengirimanTbs;
use App\Models\Petani;
use App\Models\PksPembeli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SipadisSystemTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'pemilik', string $username = null): User
    {
        $username = $username ?? $role . '_' . uniqid();

        return User::create([
            'name'     => ucfirst($role) . ' Test',
            'username' => $username,
            'email'    => "{$username}@sipadis.test",
            'password' => Hash::make('password'),
            'role'     => $role,
        ]);
    }

    public function test_rbac_petugas_dilarang_mengakses_rute_pemilik(): void
    {
        $petugas = $this->createUser('petugas', 'petugas_uji');
        $pemilik = $this->createUser('pemilik', 'pemilik_uji');

        // Petugas boleh mengakses modul operasional
        $this->actingAs($petugas)->get('/')->assertStatus(200);
        $this->actingAs($petugas)->get('/petani')->assertStatus(200);
        $this->actingAs($petugas)->get('/pks-pembeli')->assertStatus(200);
        $this->actingAs($petugas)->get('/pasokan-tbs')->assertStatus(200);
        $this->actingAs($petugas)->get('/pengiriman-tbs')->assertStatus(200);
        $this->actingAs($petugas)->get('/hasil-timbang-pks')->assertStatus(200);

        // Petugas dilarang keras (403) mengakses modul sensitif milik pemilik
        $this->actingAs($petugas)->get('/harga-beli')->assertStatus(403);
        $this->actingAs($petugas)->get('/pembayaran-petani')->assertStatus(403);
        $this->actingAs($petugas)->get('/penerimaan-pks')->assertStatus(403);
        $this->actingAs($petugas)->get('/biaya-operasional')->assertStatus(403);
        $this->actingAs($petugas)->get('/laporan/pasokan')->assertStatus(403);
        $this->actingAs($petugas)->get('/laporan/pengiriman')->assertStatus(403);
        $this->actingAs($petugas)->get('/laporan/laba-rugi')->assertStatus(403);
        $this->actingAs($petugas)->get('/laporan/laba-rugi/export-pdf')->assertStatus(403);
        $this->actingAs($petugas)->get('/laporan/laba-rugi/export-excel')->assertStatus(403);

        // Pemilik dapat mengakses seluruh rute sensitif
        $this->actingAs($pemilik)->get('/harga-beli')->assertStatus(200);
        $this->actingAs($pemilik)->get('/pembayaran-petani')->assertStatus(200);
        $this->actingAs($pemilik)->get('/penerimaan-pks')->assertStatus(200);
        $this->actingAs($pemilik)->get('/biaya-operasional')->assertStatus(200);
        $this->actingAs($pemilik)->get('/laporan/pasokan')->assertStatus(200);
        $this->actingAs($pemilik)->get('/laporan/pengiriman')->assertStatus(200);
        $this->actingAs($pemilik)->get('/laporan/laba-rugi')->assertStatus(200);
    }

    public function test_validasi_menolak_input_nol_atau_negatif(): void
    {
        $pemilik = $this->createUser('pemilik');
        $petani = Petani::create([
            'nama_petani'  => 'Petani Uji',
            'no_hp'        => '08123456789',
            'alamat'       => 'Desa Sawit',
            'luas_lahan'   => 0,
            'status_aktif' => true,
        ]);

        // Pasokan TBS: berat 0, berat negatif, dan harga negatif harus ditolak
        $this->actingAs($pemilik)->post('/pasokan-tbs', [
            'tanggal'       => now()->toDateString(),
            'petani_id'     => $petani->id,
            'berat_timbang' => 0,
            'harga_beli'    => 2500,
        ])->assertSessionHasErrors('berat_timbang');

        $this->actingAs($pemilik)->post('/pasokan-tbs', [
            'tanggal'       => now()->toDateString(),
            'petani_id'     => $petani->id,
            'berat_timbang' => -10,
            'harga_beli'    => -100,
        ])->assertSessionHasErrors(['berat_timbang', 'harga_beli']);

        // Pembayaran petani: nominal 0 atau negatif harus ditolak
        $pasokan = PasokanTbs::create([
            'no_transaksi'      => 'PSK-TEST-001',
            'tanggal'           => now()->toDateString(),
            'petani_id'         => $petani->id,
            'berat_timbang'     => 100,
            'potongan'          => 0,
            'berat_netto'       => 100,
            'harga_beli'        => 2500,
            'nilai_pembelian'   => 250000,
            'status_pembayaran' => 'belum_dibayar',
            'user_id'           => $pemilik->id,
        ]);

        $this->actingAs($pemilik)->post('/pembayaran-petani', [
            'pasokan_id'        => $pasokan->id,
            'tanggal_bayar'     => now()->toDateString(),
            'jumlah_bayar'      => 0,
            'metode_pembayaran' => 'Tunai',
        ])->assertSessionHasErrors('jumlah_bayar');

        $this->actingAs($pemilik)->post('/pembayaran-petani', [
            'pasokan_id'        => $pasokan->id,
            'tanggal_bayar'     => now()->toDateString(),
            'jumlah_bayar'      => -500,
            'metode_pembayaran' => 'Tunai',
        ])->assertSessionHasErrors('jumlah_bayar');

        // Biaya operasional: nominal 0 atau negatif harus ditolak
        $this->actingAs($pemilik)->post('/biaya-operasional', [
            'tanggal'  => now()->toDateString(),
            'kategori' => 'Bahan Bakar (BBM)',
            'jumlah'   => 0,
        ])->assertSessionHasErrors('jumlah');

        $this->actingAs($pemilik)->post('/biaya-operasional', [
            'tanggal'  => now()->toDateString(),
            'kategori' => 'Bahan Bakar (BBM)',
            'jumlah'   => -1000,
        ])->assertSessionHasErrors('jumlah');
    }

    public function test_skenario_multi_petani_rafaksi_dan_selisih_berat(): void
    {
        $petugas = $this->createUser('petugas');
        $pemilik = $this->createUser('pemilik');

        $petaniA = Petani::create(['nama_petani' => 'Petani A', 'status_aktif' => true]);
        $petaniB = Petani::create(['nama_petani' => 'Petani B', 'status_aktif' => true]);
        $petaniC = Petani::create(['nama_petani' => 'Petani C', 'status_aktif' => true]);

        $pks = PksPembeli::create(['nama' => 'PKS Makmur Sejahtera']);

        HargaBeli::create([
            'tanggal_berlaku' => now()->toDateString(),
            'harga_tbs'       => 2500,
            'satuan'          => 'kg',
        ]);

        $tanggal = now()->toDateString();

        // Petugas mencatat 3 pasokan dari 3 petani berbeda (1000 + 1500 + 2500 = 5000 kg)
        $this->actingAs($petugas)->post('/pasokan-tbs', [
            'tanggal' => $tanggal, 'petani_id' => $petaniA->id, 'berat_timbang' => 1000, 'harga_beli' => 2500,
        ])->assertRedirect(route('pasokan-tbs.index'));

        $this->actingAs($petugas)->post('/pasokan-tbs', [
            'tanggal' => $tanggal, 'petani_id' => $petaniB->id, 'berat_timbang' => 1500, 'harga_beli' => 2500,
        ])->assertRedirect(route('pasokan-tbs.index'));

        $this->actingAs($petugas)->post('/pasokan-tbs', [
            'tanggal' => $tanggal, 'petani_id' => $petaniC->id, 'berat_timbang' => 2500, 'harga_beli' => 2500,
        ])->assertRedirect(route('pasokan-tbs.index'));

        $pasokanList = PasokanTbs::orderBy('id')->get();
        $this->assertCount(3, $pasokanList);
        $this->assertEquals(12500000.0, (float) $pasokanList->sum('nilai_pembelian'));

        // Gabungkan 3 pasokan dalam 1 pengiriman ke PKS
        $this->actingAs($petugas)->post('/pengiriman-tbs', [
            'tanggal_kirim' => $tanggal,
            'kendaraan'     => 'BM 8821 TU',
            'sopir'         => 'Budi',
            'pks_id'        => $pks->id,
            'pasokan_ids'   => $pasokanList->pluck('id')->all(),
            'berat_dimuat'  => [
                $pasokanList[0]->id => 1000,
                $pasokanList[1]->id => 1500,
                $pasokanList[2]->id => 2500,
            ],
        ])->assertRedirect(route('pengiriman-tbs.index'));

        $pengiriman = PengirimanTbs::firstOrFail();
        $this->assertEquals('dikirim', $pengiriman->status_pengiriman);
        $this->assertCount(3, $pengiriman->detailPengiriman);
        $this->assertEquals(5000.0, (float) $pengiriman->detailPengiriman->sum('berat_dimuat'));

        // Input nota hasil timbang PKS dengan rafaksi 150 kg
        $this->actingAs($petugas)->post('/hasil-timbang-pks', [
            'no_nota_timbang' => 'NTP-20261201-001',
            'pengiriman_id'   => $pengiriman->id,
            'bruto'           => 8000,
            'tara'            => 3100,
            'rafaksi'         => 150,
            'harga_jual'      => 3000,
        ])->assertRedirect(route('hasil-timbang-pks.index'));

        $pengiriman->refresh();
        $hasilTimbang = HasilTimbangPks::firstOrFail();

        $this->assertEquals('selesai_timbang', $pengiriman->status_pengiriman);
        $this->assertEquals(4900.0, (float) $hasilTimbang->netto);
        $this->assertEquals(4750.0, (float) $hasilTimbang->berat_dibayar);
        $this->assertEquals(14250000.0, (float) $hasilTimbang->nilai_penjualan);

        // Cek selisih tonase pada laporan pengiriman PKS (4750 - 5000 = -250 kg)
        $response = $this->actingAs($pemilik)->get('/laporan/pengiriman');
        $response->assertStatus(200);
        $response->assertViewHas('totalKirim', 5000.0);
        $response->assertViewHas('totalRafaksi', 150.0);
        $response->assertViewHas('totalBeratDibayar', 4750.0);
        $response->assertViewHas('totalSelisihBerat', -250.0);
    }

    public function test_pembayaran_bertahap_petani_dan_penerimaan_pks(): void
    {
        $pemilik = $this->createUser('pemilik');
        $petani = Petani::create(['nama_petani' => 'Petani Uji Bayar', 'status_aktif' => true]);
        $pks = PksPembeli::create(['nama' => 'PKS Sumber Sawit']);

        $pasokan = PasokanTbs::create([
            'no_transaksi'      => 'PSK-BAYAR-001',
            'tanggal'           => now()->toDateString(),
            'petani_id'         => $petani->id,
            'berat_timbang'     => 1000,
            'potongan'          => 0,
            'berat_netto'       => 1000,
            'harga_beli'        => 2500,
            'nilai_pembelian'   => 2500000,
            'status_pembayaran' => 'belum_dibayar',
            'user_id'           => $pemilik->id,
        ]);

        // Bayar 50% (Rp 1.250.000) -> status harus menjadi dibayar_sebagian
        $this->actingAs($pemilik)->post('/pembayaran-petani', [
            'pasokan_id'        => $pasokan->id,
            'tanggal_bayar'     => now()->toDateString(),
            'jumlah_bayar'      => 1250000,
            'metode_pembayaran' => 'Tunai',
            'keterangan'        => 'DP 50%',
        ])->assertRedirect(route('pembayaran-petani.index'));

        $pasokan->refresh();
        $this->assertEquals('dibayar_sebagian', $pasokan->status_pembayaran);
        $this->assertEquals(1250000.0, $pasokan->sisa_tagihan);

        // Lunasi 50% sisanya (Rp 1.250.000) -> status harus menjadi lunas
        $this->actingAs($pemilik)->post('/pembayaran-petani', [
            'pasokan_id'        => $pasokan->id,
            'tanggal_bayar'     => now()->toDateString(),
            'jumlah_bayar'      => 1250000,
            'metode_pembayaran' => 'Transfer Bank',
            'keterangan'        => 'Pelunasan 50%',
        ])->assertRedirect(route('pembayaran-petani.index'));

        $pasokan->refresh();
        $this->assertEquals('lunas', $pasokan->status_pembayaran);
        $this->assertEquals(0.0, $pasokan->sisa_tagihan);

        // Tidak boleh membayar tagihan yang sudah lunas
        $this->actingAs($pemilik)->post('/pembayaran-petani', [
            'pasokan_id'        => $pasokan->id,
            'tanggal_bayar'     => now()->toDateString(),
            'jumlah_bayar'      => 100000,
            'metode_pembayaran' => 'Tunai',
        ])->assertSessionHasErrors('pasokan_id');

        // Pengujian penerimaan bertahap dari PKS
        $pengiriman = PengirimanTbs::create([
            'no_surat_jalan'    => 'PGM-UJI-001',
            'tanggal_kirim'     => now()->toDateString(),
            'kendaraan'         => 'BM 1234 XY',
            'sopir'             => 'Andi',
            'pks_id'            => $pks->id,
            'status_pengiriman' => 'selesai_timbang',
        ]);

        $nota = HasilTimbangPks::create([
            'no_nota_timbang'   => 'NTP-UJI-001',
            'pengiriman_id'     => $pengiriman->id,
            'bruto'             => 8000,
            'tara'              => 3100,
            'netto'             => 4900,
            'rafaksi'           => 150,
            'berat_dibayar'     => 4750,
            'harga_jual'        => 3000,
            'nilai_penjualan'   => 14250000,
            'status_penerimaan' => 'belum_diterima',
            'jumlah_diterima'   => 0,
        ]);

        // Konfirmasi penerimaan dana keseluruhan dari PKS
        $this->actingAs($pemilik)->put("/penerimaan-pks/{$nota->id}", [
            'tanggal_terima_dana' => now()->toDateString(),
        ])->assertRedirect(route('penerimaan-pks.index'));

        $nota->refresh();
        $this->assertEquals('lunas', $nota->status_penerimaan);
        $this->assertEquals(14250000.0, (float) $nota->jumlah_diterima);

        // Uji reset penerimaan dana PKS
        $this->actingAs($pemilik)->post("/penerimaan-pks/{$nota->id}/reset")
            ->assertRedirect(route('penerimaan-pks.index'));

        $nota->refresh();
        $this->assertEquals('belum_diterima', $nota->status_penerimaan);
        $this->assertEquals(0.0, (float) $nota->jumlah_diterima);
    }

    public function test_rekonsiliasi_laporan_laba_rugi_arus_kas_dan_dashboard(): void
    {
        Storage::fake('public');

        $pemilik = $this->createUser('pemilik');
        $petani = Petani::create(['nama_petani' => 'Petani Rekonsiliasi', 'status_aktif' => true]);
        $pks = PksPembeli::create(['nama' => 'PKS Rekonsiliasi']);
        $today = now()->toDateString();

        // Pasokan TBS senilai Rp 12.500.000, baru dibayar Rp 2.500.000 (sisa tagihan Rp 10.000.000)
        $pasokan = PasokanTbs::create([
            'no_transaksi'      => 'PSK-REK-001',
            'tanggal'           => $today,
            'petani_id'         => $petani->id,
            'berat_timbang'     => 5000,
            'potongan'          => 0,
            'berat_netto'       => 5000,
            'harga_beli'        => 2500,
            'nilai_pembelian'   => 12500000,
            'status_pembayaran' => 'dibayar_sebagian',
            'user_id'           => $pemilik->id,
        ]);

        PembayaranPetani::create([
            'pasokan_id'        => $pasokan->id,
            'tanggal_bayar'     => $today,
            'jumlah_bayar'      => 2500000,
            'metode_pembayaran' => 'Transfer Bank',
        ]);

        // Pengiriman & Hasil Timbang PKS senilai Rp 14.250.000 (sudah diterima penuh)
        $pengiriman = PengirimanTbs::create([
            'no_surat_jalan'    => 'PGM-REK-001',
            'tanggal_kirim'     => $today,
            'kendaraan'         => 'BM 9999 AA',
            'sopir'             => 'Dedi',
            'pks_id'            => $pks->id,
            'status_pengiriman' => 'selesai_timbang',
        ]);

        HasilTimbangPks::create([
            'no_nota_timbang'     => 'NTP-REK-001',
            'pengiriman_id'       => $pengiriman->id,
            'bruto'               => 8000,
            'tara'                => 3100,
            'netto'               => 4900,
            'rafaksi'             => 150,
            'berat_dibayar'       => 4750,
            'harga_jual'          => 3000,
            'nilai_penjualan'     => 14250000,
            'status_penerimaan'   => 'lunas',
            'tanggal_terima_dana' => $today,
            'jumlah_diterima'     => 14250000,
        ]);

        // Catat 2 biaya operasional via endpoint (total Rp 600.000) dengan bukti upload
        $fakePdf = UploadedFile::fake()->create('nota-upah.pdf', 100, 'application/pdf');
        $this->actingAs($pemilik)->post('/biaya-operasional', [
            'tanggal'         => $today,
            'kategori'        => 'Upah Sopir / Ongkos Angkut',
            'keterangan'      => 'Upah angkut truk',
            'jumlah'          => 350000,
            'bukti_transaksi' => $fakePdf,
        ])->assertRedirect(route('biaya-operasional.index'));

        $this->actingAs($pemilik)->post('/biaya-operasional', [
            'tanggal'    => $today,
            'kategori'   => 'Bahan Bakar (BBM)',
            'keterangan' => 'Solar truk',
            'jumlah'     => 250000,
        ])->assertRedirect(route('biaya-operasional.index'));

        $biayaWithFile = BiayaOperasional::whereNotNull('bukti_transaksi')->firstOrFail();
        Storage::disk('public')->assertExists($biayaWithFile->bukti_transaksi);

        // Rekonsiliasi Laporan Laba-Rugi & Arus Kas:
        // Laba-Rugi = 14.250.000 - 12.500.000 - 600.000 = 1.150.000
        // Arus Kas  = 14.250.000 - 2.500.000  - 600.000 = 11.150.000
        $laporanResponse = $this->actingAs($pemilik)->get('/laporan/laba-rugi');
        $laporanResponse->assertStatus(200);
        $laporanResponse->assertViewHas('totalPenjualanPks', 14250000.0);
        $laporanResponse->assertViewHas('totalPembelianTbs', 12500000.0);
        $laporanResponse->assertViewHas('totalBiayaOperasional', 600000.0);
        $laporanResponse->assertViewHas('estimasiLabaRugi', 1150000.0);
        $laporanResponse->assertViewHas('kasMasukPks', 14250000.0);
        $laporanResponse->assertViewHas('kasKeluarPetani', 2500000.0);
        $laporanResponse->assertViewHas('kasKeluarOperasional', 600000.0);
        $laporanResponse->assertViewHas('arusKasBersih', 11150000.0);

        // Rekonsiliasi angka Dashboard Utama
        $dashboardResponse = $this->actingAs($pemilik)->get('/');
        $dashboardResponse->assertStatus(200);
        $stats = $dashboardResponse->viewData('stats');
        $this->assertEquals(11150000.0, $stats['saldo_kas_berjalan']);
        $this->assertEquals(10000000.0, $stats['tagihan_belum_lunas']);
    }

    public function test_ekspor_pdf_dan_excel_semua_laporan(): void
    {
        $pemilik = $this->createUser('pemilik');

        foreach (['pasokan', 'pengiriman', 'laba-rugi'] as $jenis) {
            $pdfResponse = $this->actingAs($pemilik)->get("/laporan/{$jenis}/export-pdf");
            $pdfResponse->assertStatus(200);
            $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
            $this->assertStringStartsWith('%PDF-', (string) $pdfResponse->getContent());

            $csvResponse = $this->actingAs($pemilik)->get("/laporan/{$jenis}/export-excel");
            $csvResponse->assertStatus(200);
            $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));
            $this->assertNotEmpty($csvResponse->streamedContent());
        }
    }

    public function test_user_can_update_profile_name_and_photo(): void
    {
        Storage::fake('public');

        $petugas = $this->createUser('petugas');
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $avatar = UploadedFile::fake()->createWithContent('avatar.png', $pngBytes);

        $this->actingAs($petugas)
            ->get(route('profile.edit'))
            ->assertStatus(200)
            ->assertSee($petugas->name);

        $this->actingAs($petugas)
            ->put(route('profile.update'), [
                'name' => 'Budi Petugas Baru',
                'foto_profil' => $avatar,
            ])
            ->assertRedirect(route('profile.edit'));

        $petugas->refresh();
        $this->assertEquals('Budi Petugas Baru', $petugas->name);
        $this->assertNotNull($petugas->foto_profil);
        Storage::disk('public')->assertExists($petugas->foto_profil);

        $savedPath = $petugas->foto_profil;

        $this->actingAs($petugas)
            ->put(route('profile.update'), [
                'name' => 'Budi Petugas Final',
                'hapus_foto' => '1',
            ])
            ->assertRedirect(route('profile.edit'));

        $petugas->refresh();
        $this->assertEquals('Budi Petugas Final', $petugas->name);
        $this->assertNull($petugas->foto_profil);
        Storage::disk('public')->assertMissing($savedPath);
    }

    public function test_login_page_renders_without_demo_account_box(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke SIPADIS');
        $response->assertDontSee('Akun Demo Pengujian');
    }

    public function test_tabel_memisahkan_baris_melebihi_10_ke_halaman_kedua(): void
    {
        $pemilik = $this->createUser('pemilik');

        for ($i = 1; $i <= 12; $i++) {
            $petani = Petani::create([
                'nama_petani'  => sprintf('Petani Paginasi %02d', $i),
                'status_aktif' => true,
            ]);

            PasokanTbs::create([
                'no_transaksi'      => sprintf('PSK-PAG-%03d', $i),
                'tanggal'           => now()->toDateString(),
                'petani_id'         => $petani->id,
                'berat_timbang'     => 100,
                'potongan'          => 0,
                'berat_netto'       => 100,
                'harga_beli'        => 2500,
                'nilai_pembelian'   => 250000,
                'status_pembayaran' => 'belum_dibayar',
                'user_id'           => $pemilik->id,
            ]);
        }

        // Petani halaman 1 = 10 baris, halaman 2 = 2 baris (dimulai dari nomor 11)
        $petaniPage1 = $this->actingAs($pemilik)->get('/petani');
        $petaniPage1->assertStatus(200);
        $this->assertCount(10, $petaniPage1->viewData('petanis'));

        $petaniPage2 = $this->actingAs($pemilik)->get('/petani?page=2');
        $petaniPage2->assertStatus(200);
        $petaniPaginator = $petaniPage2->viewData('petanis');
        $this->assertCount(2, $petaniPaginator);
        $this->assertEquals(11, $petaniPaginator->firstItem());

        // Pasokan TBS halaman 1 = 10 baris dengan grand total 12 baris, halaman 2 = 2 baris
        $pasokanPage1 = $this->actingAs($pemilik)->get('/pasokan-tbs');
        $pasokanPage1->assertStatus(200);
        $this->assertCount(10, $pasokanPage1->viewData('pasokanList'));
        $pasokanPage1->assertViewHas('totalBeratNetto', 1200.0);
        $pasokanPage1->assertViewHas('totalNilaiPembelian', 3000000.0);

        $pasokanPage2 = $this->actingAs($pemilik)->get('/pasokan-tbs?page=2');
        $pasokanPage2->assertStatus(200);
        $this->assertCount(2, $pasokanPage2->viewData('pasokanList'));

        // Laporan pasokan memisahkan halaman ke-2 tanpa memotong total ringkasan
        $laporanPage2 = $this->actingAs($pemilik)->get('/laporan/pasokan?pasokan_page=2');
        $laporanPage2->assertStatus(200);
        $this->assertCount(2, $laporanPage2->viewData('pasokanList'));
        $laporanPage2->assertViewHas('totalBerat', 1200.0);
        $laporanPage2->assertViewHas('totalPembelian', 3000000.0);
    }
}
