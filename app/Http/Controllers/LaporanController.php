<?php

namespace App\Http\Controllers;

use App\Models\BiayaOperasional;
use App\Models\HasilTimbangPks;
use App\Models\PasokanTbs;
use App\Models\PembayaranPetani;
use App\Models\PengirimanTbs;
use App\Models\Petani;
use App\Models\PksPembeli;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function pasokan(Request $request)
    {
        $data = $this->getPasokanData($request);
        $data['rekapPerPetani'] = $this->paginateCollection($data['rekapPerPetani'], $request, 10, 'rekap_page');
        $data['pasokanList'] = $this->paginateCollection($data['pasokanList'], $request, 10, 'pasokan_page');
        $data['petaniList'] = Petani::orderBy('nama_petani')->get();

        return view('laporan.pasokan', $data);
    }

    public function pengiriman(Request $request)
    {
        $data = $this->getPengirimanData($request);
        $data['pengirimanList'] = $this->paginateCollection($data['pengirimanList'], $request, 10, 'page');
        $data['pksList'] = PksPembeli::orderBy('nama')->get();

        return view('laporan.pengiriman', $data);
    }

    public function labaRugi(Request $request)
    {
        $data = $this->getLabaRugiData($request);

        return view('laporan.laba-rugi', $data);
    }

    public function exportPdf(Request $request, string $jenis): Response
    {
        [$view, $data, $orientation] = match ($jenis) {
            'pasokan'    => ['laporan.pdf.pasokan', $this->getPasokanData($request), 'landscape'],
            'pengiriman' => ['laporan.pdf.pengiriman', $this->getPengirimanData($request), 'landscape'],
            'laba-rugi'  => ['laporan.pdf.laba-rugi', $this->getLabaRugiData($request), 'portrait'],
            default      => abort(404),
        };

        $data['tanggalMulai'] = $request->input('tanggal_mulai');
        $data['tanggalSelesai'] = $request->input('tanggal_selesai');
        $filename = "laporan-{$jenis}-" . now()->format('Ymd') . '.pdf';

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data)
                ->setPaper('a4', $orientation);

            return $pdf->download($filename);
        }

        if (class_exists(\Dompdf\Dompdf::class)) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml(view($view, $data)->render());
            $dompdf->setPaper('A4', $orientation);
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        abort(500, 'Pustaka PDF (DomPDF) belum terpasang.');
    }

    public function exportExcel(Request $request, string $jenis): Response
    {
        if (! in_array($jenis, ['pasokan', 'pengiriman', 'laba-rugi'], true)) {
            abort(404);
        }

        $filename = "laporan-{$jenis}-" . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($request, $jenis) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel opens Indonesian characters cleanly
            fwrite($handle, "\xEF\xBB\xBF");

            if ($jenis === 'pasokan') {
                $data = $this->getPasokanData($request);
                fputcsv($handle, ['LAPORAN REKAP PASOKAN & PEMBELIAN TBS PETANI']);
                fputcsv($handle, ['Tanggal', 'Petani Mitra', 'Berat Pasokan (kg)', 'Harga Beli (Rp/kg)', 'Nilai Pembelian (Rp)', 'Sudah Dibayar (Rp)', 'Sisa Tagihan (Rp)', 'Status Pembayaran', 'Petugas']);

                foreach ($data['pasokanList'] as $item) {
                    fputcsv($handle, [
                        $item->tanggal->format('Y-m-d'),
                        $item->petani->nama_petani ?? '-',
                        number_format((float) $item->berat_netto, 2, '.', ''),
                        number_format((float) $item->harga_beli, 2, '.', ''),
                        number_format((float) $item->nilai_pembelian, 2, '.', ''),
                        number_format($item->total_dibayar, 2, '.', ''),
                        number_format($item->sisa_tagihan, 2, '.', ''),
                        $item->status_pembayaran,
                        $item->user->name ?? '-',
                    ]);
                }

                fputcsv($handle, []);
                fputcsv($handle, [
                    'TOTAL',
                    '',
                    number_format($data['totalBerat'], 2, '.', ''),
                    '',
                    number_format($data['totalPembelian'], 2, '.', ''),
                    number_format($data['totalDibayar'], 2, '.', ''),
                    number_format($data['totalSisaTagihan'], 2, '.', ''),
                ]);
            } elseif ($jenis === 'pengiriman') {
                $data = $this->getPengirimanData($request);
                fputcsv($handle, ['LAPORAN REKAP PENGIRIMAN & SELISIH TIMBANGAN (RAFAKSI) PKS']);
                fputcsv($handle, ['Tanggal Kirim', 'PKS Tujuan', 'Kendaraan', 'Sopir', 'Status', 'Berat Kirim (kg)', 'Netto PKS (kg)', 'Rafaksi (kg)', 'Berat Dibayar PKS (kg)', 'Selisih Berat (kg)', 'Nilai Penjualan (Rp)']);

                foreach ($data['pengirimanList'] as $row) {
                    $p = $row['pengiriman'];
                    fputcsv($handle, [
                        $p->tanggal_kirim->format('Y-m-d'),
                        $p->pks->nama ?? '-',
                        $p->kendaraan,
                        $p->sopir,
                        $p->status_pengiriman,
                        number_format($row['total_kirim'], 2, '.', ''),
                        $row['netto_pks'] !== null ? number_format($row['netto_pks'], 2, '.', '') : '-',
                        $row['rafaksi'] !== null ? number_format($row['rafaksi'], 2, '.', '') : '-',
                        $row['berat_dibayar'] !== null ? number_format($row['berat_dibayar'], 2, '.', '') : '-',
                        $row['selisih_berat'] !== null ? number_format($row['selisih_berat'], 2, '.', '') : '-',
                        $row['nilai_penjualan'] !== null ? number_format($row['nilai_penjualan'], 2, '.', '') : '-',
                    ]);
                }

                fputcsv($handle, []);
                fputcsv($handle, [
                    'TOTAL', '', '', '', '',
                    number_format($data['totalKirim'], 2, '.', ''),
                    number_format($data['totalNettoPks'], 2, '.', ''),
                    number_format($data['totalRafaksi'], 2, '.', ''),
                    number_format($data['totalBeratDibayar'], 2, '.', ''),
                    number_format($data['totalSelisihBerat'], 2, '.', ''),
                    number_format($data['totalNilaiPenjualan'], 2, '.', ''),
                ]);
            } else {
                $data = $this->getLabaRugiData($request);
                fputcsv($handle, ['LAPORAN ARUS KAS & ESTIMASI LABA-RUGI SIPADIS']);
                fputcsv($handle, ['Komponen Laba-Rugi', 'Nominal (Rp)']);
                fputcsv($handle, ['Total Penjualan PKS', number_format($data['totalPenjualanPks'], 2, '.', '')]);
                fputcsv($handle, ['Total Pembelian TBS Petani', number_format($data['totalPembelianTbs'], 2, '.', '')]);
                fputcsv($handle, ['Total Biaya Operasional', number_format($data['totalBiayaOperasional'], 2, '.', '')]);
                fputcsv($handle, ['Estimasi Laba / Rugi Bersih', number_format($data['estimasiLabaRugi'], 2, '.', '')]);
                fputcsv($handle, []);
                fputcsv($handle, ['Rincian Biaya Operasional per Kategori', 'Nominal (Rp)']);
                foreach ($data['rincianBiaya'] as $kategori => $jumlah) {
                    fputcsv($handle, [$kategori, number_format($jumlah, 2, '.', '')]);
                }
                fputcsv($handle, []);
                fputcsv($handle, ['Komponen Arus Kas (Cash Flow)', 'Nominal (Rp)']);
                fputcsv($handle, ['Kas Masuk dari PKS', number_format($data['kasMasukPks'], 2, '.', '')]);
                fputcsv($handle, ['Kas Keluar Pembayaran Petani', number_format($data['kasKeluarPetani'], 2, '.', '')]);
                fputcsv($handle, ['Kas Keluar Biaya Operasional', number_format($data['kasKeluarOperasional'], 2, '.', '')]);
                fputcsv($handle, ['Arus Kas Bersih', number_format($data['arusKasBersih'], 2, '.', '')]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function getPasokanData(Request $request): array
    {
        $query = PasokanTbs::with(['petani', 'user'])
            ->withSum('pembayaranPetani', 'jumlah_bayar');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->input('tanggal_selesai'));
        }

        if ($request->filled('petani_id')) {
            $query->where('petani_id', $request->input('petani_id'));
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->input('status_pembayaran'));
        }

        $pasokanList = $query->orderByDesc('tanggal')->orderByDesc('id')->get();

        $rekapPerPetani = $pasokanList->groupBy('petani_id')->map(function ($items) {
            $first = $items->first();
            return [
                'nama_petani'      => $first?->petani?->nama_petani ?? '-',
                'jumlah_transaksi' => $items->count(),
                'total_berat'      => (float) $items->sum('berat_netto'),
                'total_pembelian'  => (float) $items->sum('nilai_pembelian'),
                'total_dibayar'    => (float) $items->sum(fn (PasokanTbs $i) => $i->total_dibayar),
                'sisa_tagihan'     => (float) $items->sum(fn (PasokanTbs $i) => $i->sisa_tagihan),
            ];
        })->sortByDesc('total_berat')->values();

        return [
            'pasokanList'      => $pasokanList,
            'rekapPerPetani'   => $rekapPerPetani,
            'totalBerat'       => (float) $pasokanList->sum('berat_netto'),
            'totalPembelian'   => (float) $pasokanList->sum('nilai_pembelian'),
            'totalDibayar'     => (float) $pasokanList->sum(fn (PasokanTbs $i) => $i->total_dibayar),
            'totalSisaTagihan' => (float) $pasokanList->sum(fn (PasokanTbs $i) => $i->sisa_tagihan),
        ];
    }

    private function getPengirimanData(Request $request): array
    {
        $query = PengirimanTbs::with(['pks', 'detailPengiriman', 'hasilTimbangPks']);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_kirim', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_kirim', '<=', $request->input('tanggal_selesai'));
        }

        if ($request->filled('pks_id')) {
            $query->where('pks_id', $request->input('pks_id'));
        }

        if ($request->filled('status_pengiriman')) {
            $query->where('status_pengiriman', $request->input('status_pengiriman'));
        }

        $records = $query->orderByDesc('tanggal_kirim')->orderByDesc('id')->get();

        $pengirimanList = $records->map(function (PengirimanTbs $p) {
            $totalKirim = (float) $p->detailPengiriman->sum('berat_dimuat');
            $ht = $p->hasilTimbangPks;
            $nettoPks = $ht ? (float) $ht->netto : null;
            $rafaksi = $ht ? (float) $ht->rafaksi : null;
            $beratDibayar = $ht ? (float) $ht->berat_dibayar : null;
            $selisihBerat = $beratDibayar !== null ? round($beratDibayar - $totalKirim, 2) : null;
            $nilaiPenjualan = $ht ? (float) $ht->nilai_penjualan : null;

            return [
                'pengiriman'      => $p,
                'total_kirim'     => $totalKirim,
                'netto_pks'       => $nettoPks,
                'rafaksi'         => $rafaksi,
                'berat_dibayar'   => $beratDibayar,
                'selisih_berat'   => $selisihBerat,
                'nilai_penjualan' => $nilaiPenjualan,
            ];
        });

        return [
            'pengirimanList'      => $pengirimanList,
            'totalKirim'          => (float) $pengirimanList->sum('total_kirim'),
            'totalNettoPks'       => (float) $pengirimanList->sum(fn ($r) => $r['netto_pks'] ?? 0),
            'totalRafaksi'        => (float) $pengirimanList->sum(fn ($r) => $r['rafaksi'] ?? 0),
            'totalBeratDibayar'   => (float) $pengirimanList->sum(fn ($r) => $r['berat_dibayar'] ?? 0),
            'totalSelisihBerat'   => (float) $pengirimanList->sum(fn ($r) => $r['selisih_berat'] ?? 0),
            'totalNilaiPenjualan' => (float) $pengirimanList->sum(fn ($r) => $r['nilai_penjualan'] ?? 0),
        ];
    }

    private function getLabaRugiData(Request $request): array
    {
        $mulai = $request->input('tanggal_mulai');
        $selesai = $request->input('tanggal_selesai');

        // 1. Laba-Rugi Operasional
        $penjualanQuery = HasilTimbangPks::query();
        if ($mulai || $selesai) {
            $penjualanQuery->whereHas('pengiriman', function ($q) use ($mulai, $selesai) {
                if ($mulai) {
                    $q->whereDate('tanggal_kirim', '>=', $mulai);
                }
                if ($selesai) {
                    $q->whereDate('tanggal_kirim', '<=', $selesai);
                }
            });
        }
        $totalPenjualanPks = (float) $penjualanQuery->sum('nilai_penjualan');

        $pembelianQuery = PasokanTbs::query();
        if ($mulai) {
            $pembelianQuery->whereDate('tanggal', '>=', $mulai);
        }
        if ($selesai) {
            $pembelianQuery->whereDate('tanggal', '<=', $selesai);
        }
        $totalPembelianTbs = (float) $pembelianQuery->sum('nilai_pembelian');

        $biayaQuery = BiayaOperasional::query();
        if ($mulai) {
            $biayaQuery->whereDate('tanggal', '>=', $mulai);
        }
        if ($selesai) {
            $biayaQuery->whereDate('tanggal', '<=', $selesai);
        }
        $biayaRecords = $biayaQuery->get();
        $totalBiayaOperasional = (float) $biayaRecords->sum('jumlah');

        $rincianBiaya = [];
        foreach (BiayaOperasional::KATEGORI_LIST as $kategori) {
            $rincianBiaya[$kategori] = (float) $biayaRecords->where('kategori', $kategori)->sum('jumlah');
        }

        $estimasiLabaRugi = round($totalPenjualanPks - $totalPembelianTbs - $totalBiayaOperasional, 2);

        // 2. Arus Kas (Cash Flow)
        $kasMasukQuery = HasilTimbangPks::where('jumlah_diterima', '>', 0);
        if ($mulai) {
            $kasMasukQuery->whereDate('tanggal_terima_dana', '>=', $mulai);
        }
        if ($selesai) {
            $kasMasukQuery->whereDate('tanggal_terima_dana', '<=', $selesai);
        }
        $kasMasukPks = (float) $kasMasukQuery->sum('jumlah_diterima');

        $kasKeluarPetaniQuery = PembayaranPetani::query();
        if ($mulai) {
            $kasKeluarPetaniQuery->whereDate('tanggal_bayar', '>=', $mulai);
        }
        if ($selesai) {
            $kasKeluarPetaniQuery->whereDate('tanggal_bayar', '<=', $selesai);
        }
        $kasKeluarPetani = (float) $kasKeluarPetaniQuery->sum('jumlah_bayar');

        $kasKeluarOperasional = $totalBiayaOperasional;
        $arusKasBersih = round($kasMasukPks - $kasKeluarPetani - $kasKeluarOperasional, 2);

        return [
            'totalPenjualanPks'     => $totalPenjualanPks,
            'totalPembelianTbs'     => $totalPembelianTbs,
            'totalBiayaOperasional' => $totalBiayaOperasional,
            'rincianBiaya'          => $rincianBiaya,
            'estimasiLabaRugi'      => $estimasiLabaRugi,
            'kasMasukPks'           => $kasMasukPks,
            'kasKeluarPetani'       => $kasKeluarPetani,
            'kasKeluarOperasional'  => $kasKeluarOperasional,
            'arusKasBersih'         => $arusKasBersih,
        ];
    }

    /**
     * Paginasi collection laporan di sisi tampilan tanpa mengubah perhitungan ringkasan & ekspor.
     */
    private function paginateCollection(Collection $items, Request $request, int $perPage = 10, string $pageName = 'page'): LengthAwarePaginator
    {
        $page = max(1, (int) $request->input($pageName, 1));
        $values = $items->values();

        return (new LengthAwarePaginator(
            $values->forPage($page, $perPage)->values(),
            $values->count(),
            $perPage,
            $page,
            [
                'path'     => $request->url(),
                'pageName' => $pageName,
            ]
        ))->withQueryString();
    }
}
