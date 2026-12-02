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
            'tonase_bulan_ini'          => $tonaseBulanIni,
            'transaksi_bulan_ini'       => $transaksiBulanIni,
            'total_tonase_pasokan'      => (float) PasokanTbs::sum('berat_netto'),
            'total_berat_pengiriman'    => (float) DetailPengiriman::sum('berat_dimuat'),
            'jumlah_pengiriman'         => PengirimanTbs::count(),
            'tagihan_belum_lunas'       => $tagihanBelumLunas,
            'jumlah_tagihan_belum_lunas' => $jumlahTagihanBelumLunas,
            'saldo_kas_berjalan'        => $saldoKasBerjalan,
            'total_nilai_pembelian'     => (float) PasokanTbs::sum('nilai_pembelian'),
            'total_nilai_penjualan'     => (float) HasilTimbangPks::sum('nilai_penjualan'),
            'jumlah_petani_aktif'       => Petani::where('status_aktif', true)->count(),
            'harga_aktif'               => HargaBeli::getHargaAktif(),
            'total_transaksi'           => PasokanTbs::count(),
            'count_lunas'               => PasokanTbs::where('status_pembayaran', 'lunas')->count(),
            'count_sebagian'            => PasokanTbs::where('status_pembayaran', 'dibayar_sebagian')->count(),
            'count_belum'               => PasokanTbs::where('status_pembayaran', 'belum_dibayar')->count(),
            'top_petani'                => Petani::withCount('pasokanTbs')
                ->withSum('pasokanTbs as total_netto', 'berat_netto')
                ->orderByDesc('total_netto')
                ->take(4)
                ->get(),
            'pasokan_terbaru'           => PasokanTbs::with('petani')
                ->latest('tanggal')
                ->latest('id')
                ->take(4)
                ->get(),
            'distribusi_pks'            => PksPembeli::withCount('pengirimanTbs')
                ->orderByDesc('pengiriman_tbs_count')
                ->take(3)
                ->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}
