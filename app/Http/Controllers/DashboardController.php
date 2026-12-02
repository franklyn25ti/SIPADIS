<?php

namespace App\Http\Controllers;

use App\Models\BiayaOperasional;
use App\Models\DetailPengiriman;
use App\Models\HargaBeli;
use App\Models\HasilTimbangPks;
use App\Models\PasokanTbs;
use App\Models\PembayaranPetani;
use App\Models\PengirimanTbs;
use App\Models\Petani;
use App\Models\PksPembeli;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = now();

        $tonaseBulanIni = (float) PasokanTbs::whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)
            ->sum('berat_netto');

        $transaksiBulanIni = PasokanTbs::whereYear('tanggal', $now->year)
            ->whereMonth('tanggal', $now->month)
            ->count();

        $pasokanBelumLunas = PasokanTbs::withSum('pembayaranPetani', 'jumlah_bayar')
            ->whereIn('status_pembayaran', ['belum_dibayar', 'dibayar_sebagian'])
            ->get();

        $tagihanBelumLunas = (float) $pasokanBelumLunas->sum(fn (PasokanTbs $item) => $item->sisa_tagihan);
        $jumlahTagihanBelumLunas = $pasokanBelumLunas->count();

        $saldoKasBerjalan = round(
            (float) HasilTimbangPks::sum('jumlah_diterima')
            - (float) PembayaranPetani::sum('jumlah_bayar')
            - (float) BiayaOperasional::sum('jumlah'),
            2
        );

        $stats = [
            'tonase_bulan_ini'           => $tonaseBulanIni,
            'transaksi_bulan_ini'        => $transaksiBulanIni,
            'total_tonase_pasokan'       => (float) PasokanTbs::sum('berat_netto'),
            'total_berat_pengiriman'     => (float) DetailPengiriman::sum('berat_dimuat'),
            'jumlah_pengiriman'          => PengirimanTbs::count(),
            'tagihan_belum_lunas'        => $tagihanBelumLunas,
            'jumlah_tagihan_belum_lunas' => $jumlahTagihanBelumLunas,
            'saldo_kas_berjalan'         => $saldoKasBerjalan,
            'total_nilai_pembelian'      => (float) PasokanTbs::sum('nilai_pembelian'),
            'total_nilai_penjualan'      => (float) HasilTimbangPks::sum('nilai_penjualan'),
            'jumlah_petani_aktif'        => Petani::where('status_aktif', true)->count(),
            'harga_aktif'                => HargaBeli::getHargaAktif(),
            'total_transaksi'            => PasokanTbs::count(),
            'count_lunas'                => PasokanTbs::where('status_pembayaran', 'lunas')->count(),
            'count_sebagian'             => PasokanTbs::where('status_pembayaran', 'dibayar_sebagian')->count(),
            'count_belum'                => PasokanTbs::where('status_pembayaran', 'belum_dibayar')->count(),
            'top_petani'                 => Petani::withCount('pasokanTbs')
                ->withSum('pasokanTbs as total_netto', 'berat_netto')
                ->orderByDesc('total_netto')
                ->take(4)
                ->get(),
            'pasokan_terbaru'            => PasokanTbs::with('petani')
                ->latest('tanggal')
                ->latest('id')
                ->take(4)
                ->get(),
            'distribusi_pks'             => PksPembeli::withCount('pengirimanTbs')
                ->orderByDesc('pengiriman_tbs_count')
                ->take(3)
                ->get(),
            'chart_periods'              => $this->buildChartPeriods($now),
        ];

        return view('dashboard', compact('stats'));
    }

    private function buildChartPeriods(Carbon $now): array
    {
        $periodConfigs = [
            'bulan_ini'      => ['prefix' => 'Bulan Ini', 'date' => $now->copy()->startOfMonth()],
            'bulan_lalu'     => ['prefix' => 'Bulan Lalu', 'date' => $now->copy()->startOfMonth()->subMonth()],
            'dua_bulan_lalu' => ['prefix' => '2 Bulan Lalu', 'date' => $now->copy()->startOfMonth()->subMonths(2)],
        ];

        $namaBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $periods = [];

        foreach ($periodConfigs as $key => $cfg) {
            /** @var Carbon $monthStart */
            $monthStart = $cfg['date'];
            $monthEnd = $monthStart->copy()->endOfMonth();
            $lastDay = (int) $monthEnd->day;
            $bulanShort = $namaBulan[(int) $monthStart->month] . ' ' . $monthStart->year;

            $ranges = [
                [1, 6, '1–6 ' . $namaBulan[(int) $monthStart->month]],
                [7, 12, '7–12 ' . $namaBulan[(int) $monthStart->month]],
                [13, 18, '13–18 ' . $namaBulan[(int) $monthStart->month]],
                [19, 24, '19–24 ' . $namaBulan[(int) $monthStart->month]],
                [25, $lastDay, '25–' . $lastDay . ' ' . $namaBulan[(int) $monthStart->month]],
            ];

            $pasokanBulan = PasokanTbs::whereBetween('tanggal', [
                $monthStart->toDateString(),
                $monthEnd->toDateString(),
            ])->get();

            $penjualanBulan = HasilTimbangPks::with('pengiriman')
                ->whereHas('pengiriman', function ($q) use ($monthStart, $monthEnd) {
                    $q->whereBetween('tanggal_kirim', [
                        $monthStart->toDateString(),
                        $monthEnd->toDateString(),
                    ]);
                })
                ->get();

            $pembelianPoints = [];
            $penjualanPoints = [];

            foreach ($ranges as $idx => [$startDay, $endDay, $rangeLabel]) {
                $pasokanBucket = $pasokanBulan->filter(function (PasokanTbs $item) use ($startDay, $endDay) {
                    $day = (int) $item->tanggal->day;

                    return $day >= $startDay && $day <= $endDay;
                });

                $pembelianPoints[] = [
                    'label' => 'Tgl ' . $startDay . '–' . $endDay,
                    'title' => $rangeLabel . ' ' . $monthStart->year,
                    'berat' => round((float) $pasokanBucket->sum('berat_netto'), 2),
                    'nilai' => round((float) $pasokanBucket->sum('nilai_pembelian'), 2),
                    'count' => $pasokanBucket->count(),
                ];

                $penjualanBucket = $penjualanBulan->filter(function (HasilTimbangPks $item) use ($startDay, $endDay) {
                    $day = (int) ($item->pengiriman?->tanggal_kirim?->day ?? 0);

                    return $day >= $startDay && $day <= $endDay;
                });

                $penjualanPoints[] = [
                    'label' => 'Tgl ' . $startDay . '–' . $endDay,
                    'title' => $rangeLabel . ' ' . $monthStart->year,
                    'berat' => round((float) $penjualanBucket->sum('berat_dibayar'), 2),
                    'nilai' => round((float) $penjualanBucket->sum('nilai_penjualan'), 2),
                    'count' => $penjualanBucket->count(),
                ];
            }

            $totalCount = $pasokanBulan->count();
            $belumItems = $pasokanBulan->where('status_pembayaran', 'belum_dibayar');
            $sebagianItems = $pasokanBulan->where('status_pembayaran', 'dibayar_sebagian');
            $lunasItems = $pasokanBulan->where('status_pembayaran', 'lunas');

            if ($totalCount > 0) {
                $pctBelum = (int) round(($belumItems->count() / $totalCount) * 100);
                $pctSebagian = (int) round(($sebagianItems->count() / $totalCount) * 100);
                $pctLunas = max(0, 100 - $pctBelum - $pctSebagian);
            } else {
                $pctBelum = 0;
                $pctSebagian = 0;
                $pctLunas = 0;
            }

            $periods[$key] = [
                'label'             => $cfg['prefix'] . ' (' . $bulanShort . ')',
                'short_label'       => $bulanShort,
                'pembelian'         => $pembelianPoints,
                'penjualan'         => $penjualanPoints,
                'status_pembayaran' => [
                    'total'    => $totalCount,
                    'belum'    => [
                        'count' => $belumItems->count(),
                        'pct'   => $pctBelum,
                        'nilai' => round((float) $belumItems->sum('nilai_pembelian'), 2),
                    ],
                    'sebagian' => [
                        'count' => $sebagianItems->count(),
                        'pct'   => $pctSebagian,
                        'nilai' => round((float) $sebagianItems->sum('nilai_pembelian'), 2),
                    ],
                    'lunas'    => [
                        'count' => $lunasItems->count(),
                        'pct'   => $pctLunas,
                        'nilai' => round((float) $lunasItems->sum('nilai_pembelian'), 2),
                    ],
                ],
            ];
        }

        return $periods;
    }
}
