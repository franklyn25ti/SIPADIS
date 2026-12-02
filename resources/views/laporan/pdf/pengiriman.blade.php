<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pengiriman & Rafaksi PKS - SIPADIS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 12px; }
        .header h2 { margin: 0 0 2px 0; font-size: 15px; }
        .header p { margin: 0; color: #4b5563; font-size: 9px; }
        .summary { width: 100%; margin-bottom: 12px; border-collapse: collapse; }
        .summary td { border: 1px solid #d1d5db; padding: 6px 8px; background: #f9fafb; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #d1d5db; padding: 5px 6px; }
        table.data th { background: #111827; color: #ffffff; text-align: left; font-size: 9px; }
        .text-end { text-align: right !important; }
        .text-center { text-align: center !important; }
        tfoot td { background: #f3f4f6; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SIPADIS — LAPORAN PENGIRIMAN & SELISIH TIMBANGAN (RAFAKSI) PKS</h2>
        <p>
            Periode: {{ $tanggalMulai ?: 'Awal' }} s/d {{ $tanggalSelesai ?: 'Sekarang' }} |
            Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
        </p>
    </div>

    <table class="summary">
        <tr>
            <td><strong>Berat Kirim:</strong> {{ number_format($totalKirim, 2, ',', '.') }} kg</td>
            <td><strong>Berat Dibayar PKS:</strong> {{ number_format($totalBeratDibayar, 2, ',', '.') }} kg</td>
            <td><strong>Total Rafaksi:</strong> {{ number_format($totalRafaksi, 2, ',', '.') }} kg</td>
            <td><strong>Selisih Berat:</strong> {{ ($totalSelisihBerat >= 0 ? '+' : '') . number_format($totalSelisihBerat, 2, ',', '.') }} kg</td>
            <td><strong>Nilai Penjualan:</strong> Rp {{ number_format($totalNilaiPenjualan, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center">#</th>
                <th>Tgl Kirim</th>
                <th>PKS Tujuan</th>
                <th>Kendaraan / Sopir</th>
                <th class="text-end">Berat Kirim (kg)</th>
                <th class="text-end">Netto PKS (kg)</th>
                <th class="text-end">Rafaksi (kg)</th>
                <th class="text-end">Dibayar (kg)</th>
                <th class="text-end">Selisih (kg)</th>
                <th class="text-end">Nilai Penjualan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengirimanList as $row)
            @php $p = $row['pengiriman']; @endphp
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $p->tanggal_kirim->format('d/m/Y') }}</td>
                <td>{{ $p->pks->nama ?? '-' }}</td>
                <td>{{ $p->kendaraan }} ({{ $p->sopir }})</td>
                <td class="text-end">{{ number_format($row['total_kirim'], 2, ',', '.') }}</td>
                <td class="text-end">{{ $row['netto_pks'] !== null ? number_format($row['netto_pks'], 2, ',', '.') : '-' }}</td>
                <td class="text-end">{{ $row['rafaksi'] !== null ? number_format($row['rafaksi'], 2, ',', '.') : '-' }}</td>
                <td class="text-end">{{ $row['berat_dibayar'] !== null ? number_format($row['berat_dibayar'], 2, ',', '.') : '-' }}</td>
                <td class="text-end">
                    @if($row['selisih_berat'] !== null)
                        {{ ($row['selisih_berat'] >= 0 ? '+' : '') . number_format($row['selisih_berat'], 2, ',', '.') }}
                    @else
                        -
                    @endif
                </td>
                <td class="text-end">
                    {{ $row['nilai_penjualan'] !== null ? 'Rp ' . number_format($row['nilai_penjualan'], 0, ',', '.') : '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center">Tidak ada data pengiriman TBS ke PKS.</td>
            </tr>
            @endforelse
        </tbody>
        @if($pengirimanList->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="4" class="text-end">TOTAL</td>
                <td class="text-end">{{ number_format($totalKirim, 2, ',', '.') }}</td>
                <td class="text-end">{{ number_format($totalNettoPks, 2, ',', '.') }}</td>
                <td class="text-end">{{ number_format($totalRafaksi, 2, ',', '.') }}</td>
                <td class="text-end">{{ number_format($totalBeratDibayar, 2, ',', '.') }}</td>
                <td class="text-end">{{ ($totalSelisihBerat >= 0 ? '+' : '') . number_format($totalSelisihBerat, 2, ',', '.') }}</td>
                <td class="text-end">Rp {{ number_format($totalNilaiPenjualan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
</body>
</html>
