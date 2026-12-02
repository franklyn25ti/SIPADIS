<?php

namespace Database\Seeders;

use App\Models\BiayaOperasional;
use App\Models\DetailPengiriman;
use App\Models\HargaBeli;
use App\Models\HasilTimbangPks;
use App\Models\PasokanTbs;
use App\Models\PembayaranPetani;
use App\Models\PengirimanTbs;
use App\Models\Petani;
use App\Models\PksPembeli;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $pemilik = User::firstOrCreate(
            ['email' => 'pemilik@sipadis.com'],
            [
                'name'     => 'Pemilik Usaha (Admin)',
                'username' => 'pemilik',
                'password' => Hash::make('password'),
                'role'     => 'pemilik',
            ]
        );

        $petugas = User::firstOrCreate(
            ['email' => 'petugas@sipadis.com'],
            [
                'name'     => 'Petugas Timbangan',
                'username' => 'petugas',
                'password' => Hash::make('password'),
                'role'     => 'petugas',
            ]
        );

        $today = now();
        $startOfMonth = $today->copy()->startOfMonth();
        $dateWithinMonth = function (int $daysAgo) use ($today, $startOfMonth): string {
            $candidate = $today->copy()->subDays($daysAgo);
            if ($candidate->lt($startOfMonth)) {
                return $startOfMonth->toDateString();
            }

            return $candidate->toDateString();
        };

        // 1. Petani Mitra (6 petani)
        $petaniData = [
            ['nama_petani' => 'H. Suryono',    'no_hp' => '0812-7711-2201', 'alamat' => 'Desa Bukit Kemuning', 'luas_lahan' => 0, 'status_aktif' => true],
            ['nama_petani' => 'Hendra Wijaya', 'no_hp' => '0813-6622-3302', 'alamat' => 'Desa Suka Makmur',    'luas_lahan' => 0, 'status_aktif' => true],
            ['nama_petani' => 'Ratna Sari',    'no_hp' => '0821-8833-4403', 'alamat' => 'Desa Karya Mukti',    'luas_lahan' => 0, 'status_aktif' => true],
            ['nama_petani' => 'Mulyadi',       'no_hp' => '0852-9944-5504', 'alamat' => 'Desa Sumber Jaya',    'luas_lahan' => 0, 'status_aktif' => true],
            ['nama_petani' => 'Darmawan',      'no_hp' => '0812-5566-7705', 'alamat' => 'Desa Tanjung Harapan','luas_lahan' => 0, 'status_aktif' => true],
            ['nama_petani' => 'Lukman Hakim',  'no_hp' => '0813-4455-6606', 'alamat' => 'Desa Mekar Sari',     'luas_lahan' => 0, 'status_aktif' => false],
        ];

        $petanis = [];
        foreach ($petaniData as $row) {
            $petanis[$row['nama_petani']] = Petani::updateOrCreate(
                ['nama_petani' => $row['nama_petani']],
                $row
            );
        }

        // 2. PKS / Pembeli (3 pabrik)
        $pksData = [
            ['nama' => 'PT. Sawit Inti Perkasa (PKS I)', 'alamat' => 'Jl. Lintas Timur KM 34',        'no_kontak' => '0811-7501-100', 'keterangan' => 'Pabrik utama tujuan pengiriman'],
            ['nama' => 'PT. Agro Makmur Lestari',        'alamat' => 'Kawasan Industri Sawit KM 18',  'no_kontak' => '0811-7502-200', 'keterangan' => 'Penerimaan jam 07.00 - 17.00 WIB'],
            ['nama' => 'PT. Mitra Palma Nusantara',      'alamat' => 'Desa Muara Sawit KM 12',        'no_kontak' => '0811-7503-300', 'keterangan' => 'Pembayaran transfer H+2'],
        ];

        $pksMap = [];
        foreach ($pksData as $row) {
            $pksMap[$row['nama']] = PksPembeli::updateOrCreate(
                ['nama' => $row['nama']],
                $row
            );
        }

        // 3. Harga Beli Harian (3 riwayat harga)
        $hargaData = [
            ['tanggal_berlaku' => Carbon::now()->subDays(7)->toDateString(), 'harga_tbs' => 2500, 'satuan' => 'kg', 'keterangan' => 'Harga awal pekan'],
            ['tanggal_berlaku' => Carbon::now()->subDays(3)->toDateString(), 'harga_tbs' => 2520, 'satuan' => 'kg', 'keterangan' => 'Penyesuaian kenaikan CPO'],
            ['tanggal_berlaku' => $today->toDateString(),                      'harga_tbs' => 2560, 'satuan' => 'kg', 'keterangan' => 'Harga beli harian aktif'],
        ];

        foreach ($hargaData as $row) {
            HargaBeli::updateOrCreate(
                ['tanggal_berlaku' => $row['tanggal_berlaku']],
                $row
            );
        }

        // 4. Pasokan TBS (8 transaksi bulan ini + 4 transaksi bulan lalu)
        $lastMonth = $today->copy()->subMonthNoOverflow();

        $pasokanSpecs = [
            ['no' => 'PSK-DEMO-001', 'tgl' => $dateWithinMonth(5), 'petani' => 'H. Suryono',    'berat' => 2200, 'harga' => 2500, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-002', 'tgl' => $dateWithinMonth(5), 'petani' => 'Hendra Wijaya', 'berat' => 1800, 'harga' => 2500, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-003', 'tgl' => $dateWithinMonth(3), 'petani' => 'Ratna Sari',    'berat' => 2000, 'harga' => 2520, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-004', 'tgl' => $dateWithinMonth(3), 'petani' => 'Mulyadi',       'berat' => 1600, 'harga' => 2520, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-005', 'tgl' => $dateWithinMonth(2), 'petani' => 'Darmawan',      'berat' => 1400, 'harga' => 2520, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-006', 'tgl' => $dateWithinMonth(1), 'petani' => 'H. Suryono',    'berat' => 2500, 'harga' => 2560, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-007', 'tgl' => $today->toDateString(), 'petani' => 'Hendra Wijaya', 'berat' => 500,  'harga' => 2560, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-008', 'tgl' => $today->toDateString(), 'petani' => 'Ratna Sari',    'berat' => 450,  'harga' => 2560, 'user' => $pemilik->id],
            // Data bulan sebelumnya
            ['no' => 'PSK-DEMO-L01', 'tgl' => $lastMonth->copy()->day(3)->toDateString(),  'petani' => 'H. Suryono',    'berat' => 1500, 'harga' => 2400, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-L02', 'tgl' => $lastMonth->copy()->day(10)->toDateString(), 'petani' => 'Hendra Wijaya', 'berat' => 2100, 'harga' => 2420, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-L03', 'tgl' => $lastMonth->copy()->day(17)->toDateString(), 'petani' => 'Ratna Sari',    'berat' => 1900, 'harga' => 2450, 'user' => $petugas->id],
            ['no' => 'PSK-DEMO-L04', 'tgl' => $lastMonth->copy()->day(25)->toDateString(), 'petani' => 'Mulyadi',       'berat' => 1300, 'harga' => 2480, 'user' => $petugas->id],
        ];

        $pasokanMap = [];
        foreach ($pasokanSpecs as $spec) {
            $nilai = round($spec['berat'] * $spec['harga'], 2);
            $pasokanMap[$spec['no']] = PasokanTbs::updateOrCreate(
                ['no_transaksi' => $spec['no']],
                [
                    'tanggal'         => $spec['tgl'],
                    'petani_id'       => $petanis[$spec['petani']]->id,
                    'berat_timbang'   => $spec['berat'],
                    'potongan'        => 0,
                    'berat_netto'     => $spec['berat'],
                    'harga_beli'      => $spec['harga'],
                    'nilai_pembelian' => $nilai,
                    'user_id'         => $spec['user'],
                ]
            );
        }

        // 5. Pembayaran Petani (Lunas & Dibayar Sebagian)
        $pembayaranSpecs = [
            ['no' => 'PSK-DEMO-001', 'tgl' => $dateWithinMonth(4), 'jumlah' => 5500000, 'metode' => 'Transfer Bank', 'ket' => 'Pelunasan penuh pasokan H. Suryono'],
            ['no' => 'PSK-DEMO-002', 'tgl' => $dateWithinMonth(4), 'jumlah' => 4500000, 'metode' => 'Tunai',         'ket' => 'Pelunasan tunai Hendra Wijaya'],
            ['no' => 'PSK-DEMO-003', 'tgl' => $dateWithinMonth(2), 'jumlah' => 5040000, 'metode' => 'Transfer Bank', 'ket' => 'Pelunasan pasokan Ratna Sari'],
            ['no' => 'PSK-DEMO-004', 'tgl' => $dateWithinMonth(2), 'jumlah' => 2000000, 'metode' => 'Tunai',         'ket' => 'Pembayaran tahap 1 Mulyadi'],
            ['no' => 'PSK-DEMO-005', 'tgl' => $dateWithinMonth(1), 'jumlah' => 1500000, 'metode' => 'Tunai',         'ket' => 'Pembayaran tahap 1 Darmawan'],
            // Pembayaran bulan sebelumnya
            ['no' => 'PSK-DEMO-L01', 'tgl' => $lastMonth->copy()->day(4)->toDateString(),  'jumlah' => 3600000, 'metode' => 'Transfer Bank', 'ket' => 'Pelunasan bulan lalu H. Suryono'],
            ['no' => 'PSK-DEMO-L02', 'tgl' => $lastMonth->copy()->day(11)->toDateString(), 'jumlah' => 5082000, 'metode' => 'Transfer Bank', 'ket' => 'Pelunasan bulan lalu Hendra Wijaya'],
            ['no' => 'PSK-DEMO-L03', 'tgl' => $lastMonth->copy()->day(18)->toDateString(), 'jumlah' => 2500000, 'metode' => 'Tunai',         'ket' => 'Pembayaran sebagian bulan lalu Ratna Sari'],
        ];

        foreach ($pembayaranSpecs as $spec) {
            $pasokan = $pasokanMap[$spec['no']];
            PembayaranPetani::updateOrCreate(
                [
                    'pasokan_id' => $pasokan->id,
                    'keterangan' => $spec['ket'],
                ],
                [
                    'tanggal_bayar'     => $spec['tgl'],
                    'jumlah_bayar'      => $spec['jumlah'],
                    'metode_pembayaran' => $spec['metode'],
                ]
            );
        }

        foreach ($pasokanMap as $pasokan) {
            $pasokan->syncStatusPembayaran();
        }

        // 6. Pengiriman TBS ke PKS, Detail Muatan & Hasil Timbang PKS
        $pengirimanSpecs = [
            [
                'kode'      => 'PGM-DEMO-001',
                'tgl'       => $dateWithinMonth(5),
                'kendaraan' => 'Mitsubishi Canter BM 8821 TU',
                'sopir'     => 'Rudi Hartono',
                'pks'       => 'PT. Sawit Inti Perkasa (PKS I)',
                'status'    => 'selesai_timbang',
                'muatan'    => ['PSK-DEMO-001' => 2200, 'PSK-DEMO-002' => 1800],
                'nota'      => [
                    'no_nota_timbang'     => 'NTP-DEMO-001',
                    'bruto'               => 7200,
                    'tara'                => 3230,
                    'netto'               => 3970,
                    'rafaksi'             => 70,
                    'berat_dibayar'       => 3900,
                    'harga_jual'          => 3050,
                    'nilai_penjualan'     => 11895000,
                    'status_penerimaan'   => 'lunas',
                    'tanggal_terima_dana' => $dateWithinMonth(3),
                    'jumlah_diterima'     => 11895000,
                ],
            ],
            [
                'kode'      => 'PGM-DEMO-002',
                'tgl'       => $dateWithinMonth(2),
                'kendaraan' => 'Hino Dutro BM 9145 QA',
                'sopir'     => 'Agus Salim',
                'pks'       => 'PT. Agro Makmur Lestari',
                'status'    => 'selesai_timbang',
                'muatan'    => ['PSK-DEMO-003' => 2000, 'PSK-DEMO-004' => 1600, 'PSK-DEMO-005' => 1400],
                'nota'      => [
                    'no_nota_timbang'     => 'NTP-DEMO-002',
                    'bruto'               => 8400,
                    'tara'                => 3450,
                    'netto'               => 4950,
                    'rafaksi'             => 100,
                    'berat_dibayar'       => 4850,
                    'harga_jual'          => 3080,
                    'nilai_penjualan'     => 14938000,
                    'status_penerimaan'   => 'belum_diterima',
                    'tanggal_terima_dana' => null,
                    'jumlah_diterima'     => 0,
                ],
            ],
            [
                'kode'      => 'PGM-DEMO-003',
                'tgl'       => $dateWithinMonth(1),
                'kendaraan' => 'Mitsubishi Colt Diesel BM 8410 KZ',
                'sopir'     => 'Slamet Riyadi',
                'pks'       => 'PT. Mitra Palma Nusantara',
                'status'    => 'selesai_timbang',
                'muatan'    => ['PSK-DEMO-006' => 2500],
                'nota'      => [
                    'no_nota_timbang'     => 'NTP-DEMO-003',
                    'bruto'               => 5650,
                    'tara'                => 3170,
                    'netto'               => 2480,
                    'rafaksi'             => 40,
                    'berat_dibayar'       => 2440,
                    'harga_jual'          => 3100,
                    'nilai_penjualan'     => 7564000,
                    'status_penerimaan'   => 'lunas',
                    'tanggal_terima_dana' => $today->toDateString(),
                    'jumlah_diterima'     => 7564000,
                ],
            ],
            [
                'kode'      => 'PGM-DEMO-004',
                'tgl'       => $today->toDateString(),
                'kendaraan' => 'Mitsubishi Canter BM 8821 TU',
                'sopir'     => 'Rudi Hartono',
                'pks'       => 'PT. Sawit Inti Perkasa (PKS I)',
                'status'    => 'dikirim',
                'muatan'    => ['PSK-DEMO-007' => 500],
                'nota'      => null,
            ],
            // Pengiriman bulan sebelumnya
            [
                'kode'      => 'PGM-DEMO-L01',
                'tgl'       => $lastMonth->copy()->day(11)->toDateString(),
                'kendaraan' => 'Mitsubishi Canter BM 8821 TU',
                'sopir'     => 'Rudi Hartono',
                'pks'       => 'PT. Sawit Inti Perkasa (PKS I)',
                'status'    => 'selesai_timbang',
                'muatan'    => ['PSK-DEMO-L01' => 1500, 'PSK-DEMO-L02' => 2100],
                'nota'      => [
                    'no_nota_timbang'     => 'NTP-DEMO-L01',
                    'bruto'               => 6800,
                    'tara'                => 3240,
                    'netto'               => 3560,
                    'rafaksi'             => 60,
                    'berat_dibayar'       => 3500,
                    'harga_jual'          => 2950,
                    'nilai_penjualan'     => 10325000,
                    'status_penerimaan'   => 'lunas',
                    'tanggal_terima_dana' => $lastMonth->copy()->day(13)->toDateString(),
                    'jumlah_diterima'     => 10325000,
                ],
            ],
            [
                'kode'      => 'PGM-DEMO-L02',
                'tgl'       => $lastMonth->copy()->day(25)->toDateString(),
                'kendaraan' => 'Hino Dutro BM 9145 QA',
                'sopir'     => 'Agus Salim',
                'pks'       => 'PT. Agro Makmur Lestari',
                'status'    => 'selesai_timbang',
                'muatan'    => ['PSK-DEMO-L03' => 1900, 'PSK-DEMO-L04' => 1300],
                'nota'      => [
                    'no_nota_timbang'     => 'NTP-DEMO-L02',
                    'bruto'               => 6600,
                    'tara'                => 3440,
                    'netto'               => 3160,
                    'rafaksi'             => 60,
                    'berat_dibayar'       => 3100,
                    'harga_jual'          => 3000,
                    'nilai_penjualan'     => 9300000,
                    'status_penerimaan'   => 'lunas',
                    'tanggal_terima_dana' => $lastMonth->copy()->day(27)->toDateString(),
                    'jumlah_diterima'     => 9300000,
                ],
            ],
        ];

        foreach ($pengirimanSpecs as $spec) {
            $pengiriman = PengirimanTbs::updateOrCreate(
                ['no_surat_jalan' => $spec['kode']],
                [
                    'tanggal_kirim'     => $spec['tgl'],
                    'kendaraan'         => $spec['kendaraan'],
                    'sopir'             => $spec['sopir'],
                    'pks_id'            => $pksMap[$spec['pks']]->id,
                    'status_pengiriman' => $spec['status'],
                ]
            );

            foreach ($spec['muatan'] as $noPasokan => $berat) {
                DetailPengiriman::updateOrCreate(
                    [
                        'pengiriman_id' => $pengiriman->id,
                        'pasokan_id'    => $pasokanMap[$noPasokan]->id,
                    ],
                    ['berat_dimuat' => $berat]
                );
            }

            if ($spec['nota'] !== null) {
                HasilTimbangPks::updateOrCreate(
                    ['no_nota_timbang' => $spec['nota']['no_nota_timbang']],
                    array_merge($spec['nota'], ['pengiriman_id' => $pengiriman->id])
                );
            }
        }

        // 7. Biaya Operasional & Upah (4 kategori)
        $biayaSpecs = [
            ['tgl' => $dateWithinMonth(4), 'kategori' => 'Upah Sopir / Ongkos Angkut',    'ket' => 'Ongkos angkut 3 rit pengiriman TBS ke PKS', 'jumlah' => 450000],
            ['tgl' => $dateWithinMonth(3), 'kategori' => 'Upah Buruh Bongkar Muat',       'ket' => 'Upah muat TBS ke armada truk',              'jumlah' => 300000],
            ['tgl' => $dateWithinMonth(2), 'kategori' => 'Bahan Bakar (BBM)',             'ket' => 'Pengisian BBM Solar armada truk',           'jumlah' => 350000],
            ['tgl' => $dateWithinMonth(1), 'kategori' => 'Perawatan Armada & Lain-lain',  'ket' => 'Ganti oli & pengecekan rem armada',         'jumlah' => 150000],
        ];

        foreach ($biayaSpecs as $spec) {
            BiayaOperasional::updateOrCreate(
                [
                    'kategori'   => $spec['kategori'],
                    'keterangan' => $spec['ket'],
                ],
                [
                    'tanggal' => $spec['tgl'],
                    'jumlah'  => $spec['jumlah'],
                    'user_id' => $pemilik->id,
                ]
            );
        }
    }
}
