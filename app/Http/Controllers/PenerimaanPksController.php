<?php

namespace App\Http\Controllers;

use App\Models\HasilTimbangPks;
use App\Models\PksPembeli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanPksController extends Controller
{
    public function index(Request $request)
    {
        $query = HasilTimbangPks::with(['pengiriman.pks']);

        if ($request->filled('pks_id')) {
            $pksId = $request->input('pks_id');
            $query->whereHas('pengiriman', function ($q) use ($pksId) {
                $q->where('pks_id', $pksId);
            });
        }

        if ($request->filled('status_penerimaan')) {
            $query->where('status_penerimaan', $request->input('status_penerimaan'));
        }

        $allNota = (clone $query)->get();
        $totalNilaiPenjualan = (float) $allNota->sum('nilai_penjualan');
        $totalDanaDiterima = (float) $allNota->where('status_penerimaan', 'lunas')->sum('jumlah_diterima');
        $notaMenunggu = $allNota->where('status_penerimaan', '!=', 'lunas');
        $totalMenungguPencairan = (float) $notaMenunggu->sum('nilai_penjualan');
        $jumlahNotaMenunggu = $notaMenunggu->count();

        $notaList = $query->orderByDesc('id')->paginate(10)->withQueryString();
        $pksList = PksPembeli::orderBy('nama')->get();

        return view('keuangan.penerimaan-pks.index', compact(
            'notaList',
            'pksList',
            'totalNilaiPenjualan',
            'totalDanaDiterima',
            'totalMenungguPencairan',
            'jumlahNotaMenunggu'
        ));
    }

    public function edit(HasilTimbangPks $hasil_timbang_pks)
    {
        $hasil_timbang_pks->load(['pengiriman.pks']);

        return view('keuangan.penerimaan-pks.edit', ['nota' => $hasil_timbang_pks]);
    }

    public function update(Request $request, HasilTimbangPks $hasil_timbang_pks)
    {
        $validated = $request->validate([
            'tanggal_terima_dana' => 'required|date',
        ]);

        DB::transaction(function () use ($validated, $hasil_timbang_pks) {
            $nota = HasilTimbangPks::lockForUpdate()->findOrFail($hasil_timbang_pks->id);

            $nota->update([
                'jumlah_diterima'     => $nota->nilai_penjualan,
                'tanggal_terima_dana' => $validated['tanggal_terima_dana'],
                'status_penerimaan'   => 'lunas',
            ]);
        });

        return redirect()->route('penerimaan-pks.index')
            ->with('success', 'Penerimaan dana penjualan dari PKS berhasil dikonfirmasi penuh.');
    }

    public function reset(HasilTimbangPks $hasil_timbang_pks)
    {
        $hasil_timbang_pks->update([
            'jumlah_diterima'     => 0,
            'tanggal_terima_dana' => null,
            'status_penerimaan'   => 'belum_diterima',
        ]);

        return redirect()->route('penerimaan-pks.index')
            ->with('success', 'Status penerimaan dana nota PKS berhasil direset menjadi Belum Diterima.');
    }
}
