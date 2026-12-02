<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pasokan TBS Petani - SIPADIS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 12px; }
        .header h2 { margin: 0 0 2px 0; font-size: 15px; }
        .header p { margin: 0; color: #4b5563; font-size: 9px; }
        .summary { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
        .summary td { border: 1px solid #d1d5db; padding: 6px 8px; background: #f9fafb; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.data th, table.data td { border: 1px solid #d1d5db; padding: 5px 6px; }
        table.data th { background: #111827; color: #ffffff; text-align: left; font-size: 9px; }
        .text-end { text-align: right !important; }
        .text-center { text-align: center !important; }
        .fw-bold { font-weight: bold; }
        tfoot td { background: #f3f4f6; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SIPADIS — LAPORAN REKAP PASOKAN & PEMBELIAN TBS PETANI</h2>
        <p>
            Periode: {{ $tanggalMulai ?: 'Awal' }} s/d {{ $tanggalSelesai ?: 'Sekarang' }} |
            Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
        </p>
    </div>

    <table class="summary">
        <tr>
            <td><strong>Total Tonase:</strong> {{ number_format($totalBerat, 2, ',', '.') }} kg</td>
            <td><strong>Total Pembelian:</strong> Rp {{ number_format($totalPembelian, 0, ',', '.') }}</td>
            <td><strong>Sudah Dibayar:</strong> Rp {{ number_format($totalDibayar, 0, ',', '.') }}</td>
            <td><strong>Sisa Tagihan:</strong> Rp {{ number_format($totalSisaTagihan, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th>Tanggal</th>
                <th>Petani Mitra</th>
                <th class="text-end">Berat (kg)</th>
                <th class="text-end">Harga (Rp/kg)</th>
                <th class="text-end">Nilai Pembelian</th>
                <th class="text-end">Sudah Dibayar</th>
                <th class="text-end">Sisa Tagihan</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pasokanList as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                <td>{{ $item->petani->nama_petani ?? '-' }}</td>
                <td class="text-end">{{ number_format($item->berat_netto, 2, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($item->nilai_pembelian, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($item->total_dibayar, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($item->sisa_tagihan, 0, ',', '.') }}</td>
                <td class="text-center">{{ str_replace('_', ' ', strtoupper($item->status_pembayaran)) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data pasokan TBS.</td>
            </tr>
            @endforelse
        </tbody>
        @if($pasokanList->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="3" class="text-end">TOTAL</td>
                <td class="text-end">{{ number_format($totalBerat, 2, ',', '.') }} kg</td>
                <td></td>
                <td class="text-end">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($totalSisaTagihan, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>
</body>
</html>
