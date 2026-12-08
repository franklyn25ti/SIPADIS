<?php

namespace App\Http\Controllers;

use App\Models\BiayaOperasional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BiayaOperasionalController extends Controller
{
    public function index(Request $request)
    {
        $query = BiayaOperasional::with('user');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->input('tanggal_selesai'));
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->input('kategori'));
        }

        $allBiaya = (clone $query)->get();
        $totalBiaya = (float) $allBiaya->sum('jumlah');
        $totalUpah = (float) $allBiaya->whereIn('kategori', [
            'Upah Sopir / Ongkos Angkut',
            'Upah Buruh Bongkar Muat',
        ])->sum('jumlah');
        $totalBbmPerawatan = (float) $allBiaya->whereIn('kategori', [
            'Bahan Bakar (BBM)',
            'Perawatan Armada & Lain-lain',
        ])->sum('jumlah');

        $biayaList = $query->orderByDesc('tanggal')->orderByDesc('id')->paginate(10)->withQueryString();
        $kategoriList = BiayaOperasional::KATEGORI_LIST;

        return view('keuangan.operasional.index', compact(
            'biayaList',
            'kategoriList',
            'totalBiaya',
            'totalUpah',
            'totalBbmPerawatan'
        ));
    }

    public function create()
    {
        $kategoriList = BiayaOperasional::KATEGORI_LIST;

        return view('keuangan.operasional.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'         => 'required|date',
            'kategori'        => ['required', 'string', Rule::in(BiayaOperasional::KATEGORI_LIST)],
            'keterangan'      => 'nullable|string',
            'jumlah'          => 'required|numeric|gt:0',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_transaksi')) {
            $buktiPath = $request->file('bukti_transaksi')->store('bukti_biaya', 'public');
        }

        BiayaOperasional::create([
            'tanggal'         => $validated['tanggal'],
            'kategori'        => $validated['kategori'],
            'keterangan'      => $validated['keterangan'] ?? null,
            'jumlah'          => round((float) $validated['jumlah'], 2),
            'bukti_transaksi' => $buktiPath,
            'user_id'         => $request->user()?->id,
        ]);

        return redirect()->route('biaya-operasional.index')
            ->with('success', 'Data biaya operasional berhasil dicatat.');
    }

    public function edit(BiayaOperasional $biaya_operasional)
    {
        return view('keuangan.operasional.edit', [
            'biaya'        => $biaya_operasional,
            'kategoriList' => BiayaOperasional::KATEGORI_LIST,
        ]);
    }

    public function update(Request $request, BiayaOperasional $biaya_operasional)
    {
        $validated = $request->validate([
            'tanggal'         => 'required|date',
            'kategori'        => ['required', 'string', Rule::in(BiayaOperasional::KATEGORI_LIST)],
            'keterangan'      => 'nullable|string',
            'jumlah'          => 'required|numeric|gt:0',
            'bukti_transaksi' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
            'hapus_bukti'     => 'nullable|boolean',
        ]);

        $buktiPath = $biaya_operasional->bukti_transaksi;

        if ($request->hasFile('bukti_transaksi')) {
            if ($buktiPath && Storage::disk('public')->exists($buktiPath)) {
                Storage::disk('public')->delete($buktiPath);
            }
            $buktiPath = $request->file('bukti_transaksi')->store('bukti_biaya', 'public');
        } elseif ($request->boolean('hapus_bukti') && $buktiPath) {
            if (Storage::disk('public')->exists($buktiPath)) {
                Storage::disk('public')->delete($buktiPath);
            }
            $buktiPath = null;
        }

        $biaya_operasional->update([
            'tanggal'         => $validated['tanggal'],
            'kategori'        => $validated['kategori'],
            'keterangan'      => $validated['keterangan'] ?? null,
            'jumlah'          => round((float) $validated['jumlah'], 2),
            'bukti_transaksi' => $buktiPath,
        ]);

        return redirect()->route('biaya-operasional.index')
            ->with('success', 'Data biaya operasional berhasil diperbarui.');
    }

    public function destroy(BiayaOperasional $biaya_operasional)
    {
        if ($biaya_operasional->bukti_transaksi && Storage::disk('public')->exists($biaya_operasional->bukti_transaksi)) {
            Storage::disk('public')->delete($biaya_operasional->bukti_transaksi);
        }

        $biaya_operasional->delete();

        return redirect()->route('biaya-operasional.index')
            ->with('success', 'Data biaya operasional berhasil dihapus.');
    }
}
