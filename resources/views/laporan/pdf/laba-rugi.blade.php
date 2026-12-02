<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Arus Kas & Estimasi Laba-Rugi - SIPADIS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 8px; margin-bottom: 16px; }
        .header h2 { margin: 0 0 3px 0; font-size: 16px; }
        .header p { margin: 0; color: #4b5563; font-size: 10px; }
        h3 { font-size: 13px; margin: 16px 0 6px 0; color: #111827; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.data th, table.data td { border: 1px solid #d1d5db; padding: 7px 10px; }
        table.data th { background: #111827; color: #ffffff; text-align: left; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .bg-soft { background: #f3f4f6; }
        .ps-4 { padding-left: 24px !important; color: #4b5563; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SIPADIS — LAPORAN ARUS KAS & ESTIMASI LABA-RUGI</h2>
        <p>
            Periode: {{ $tanggalMulai ?: 'Awal' }} s/d {{ $tanggalSelesai ?: 'Sekarang' }} |
            Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
        </p>
    </div>

    <h3>1. Laporan Estimasi Laba-Rugi Operasional</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Komponen Laba-Rugi</th>
                <th class="text-end">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="fw-bold">Pendapatan Penjualan TBS ke PKS</td>
                <td class="text-end fw-bold">+ Rp {{ number_format($totalPenjualanPks, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Beban Pembelian TBS dari Petani</td>
                <td class="text-end fw-bold">- Rp {{ number_format($totalPembelianTbs, 0, ',', '.') }}</td>
            </tr>
            @foreach($rincianBiaya as $kategori => $jumlah)
            <tr>
                <td class="ps-4">Biaya: {{ $kategori }}</td>
                <td class="text-end">- Rp {{ number_format($jumlah, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr>
                <td class="fw-bold">Total Biaya Operasional & Upah</td>
                <td class="text-end fw-bold">- Rp {{ number_format($totalBiayaOperasional, 0, ',', '.') }}</td>
            </tr>
            <tr class="bg-soft">
                <td class="fw-bold">ESTIMASI LABA / RUGI BERSIH</td>
                <td class="text-end fw-bold">Rp {{ number_format($estimasiLabaRugi, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h3>2. Laporan Arus Kas (Cash Flow)</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Komponen Arus Kas</th>
                <th class="text-end">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Kas Masuk — Penerimaan Dana dari PKS</td>
                <td class="text-end">+ Rp {{ number_format($kasMasukPks, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kas Keluar — Pembayaran ke Petani Mitra</td>
                <td class="text-end">- Rp {{ number_format($kasKeluarPetani, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kas Keluar — Biaya Operasional & Upah</td>
                <td class="text-end">- Rp {{ number_format($kasKeluarOperasional, 0, ',', '.') }}</td>
            </tr>
            <tr class="bg-soft">
                <td class="fw-bold">ARUS KAS BERSIH</td>
                <td class="text-end fw-bold">Rp {{ number_format($arusKasBersih, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
