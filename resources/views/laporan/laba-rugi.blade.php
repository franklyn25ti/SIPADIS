@extends('app')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon">
                <i class="pe-7s-graph2 icon-gradient bg-grow-early"></i>
            </div>
            <div>Laporan Arus Kas & Estimasi Laba-Rugi
                <div class="page-title-subheading">Rekonsiliasi penjualan PKS, pembelian TBS petani, biaya operasional, serta arus kas masuk dan keluar</div>
            </div>
        </div>
        <div class="page-title-actions d-flex gap-2">
            <a href="{{ route('laporan.export-pdf', ['jenis' => 'laba-rugi'] + request()->query()) }}" class="btn btn-danger btn-shadow">
                <i class="fa fa-file-pdf me-1"></i> Ekspor PDF
            </a>
            <a href="{{ route('laporan.export-excel', ['jenis' => 'laba-rugi'] + request()->query()) }}" class="btn btn-success btn-shadow">
                <i class="fa fa-file-excel me-1"></i> Ekspor Excel (CSV)
            </a>
        </div>
    </div>
</div>

<!-- Filter Card -->
<div class="main-card mb-4 card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('laporan.laba-rugi') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter me-1"></i> Terapkan Periode
                </button>
                @if(request()->anyFilled(['tanggal_mulai', 'tanggal_selesai']))
                    <a href="{{ route('laporan.laba-rugi') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- 4 Summary KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-dark">
            <span class="q-kpi-icon"><i class="fa fa-chart-line"></i></span>
            <div class="q-kpi-label">Estimasi Laba / Rugi Bersih</div>
            <div class="q-kpi-value {{ $estimasiLabaRugi < 0 ? 'text-danger' : 'text-warning' }}">
                Rp {{ number_format($estimasiLabaRugi, 0, ',', '.') }}
            </div>
            <div class="q-kpi-trend text-secondary">Penjualan - Pembelian - Operasional</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon"><i class="fa fa-arrow-circle-up text-success"></i></span>
            <div class="q-kpi-label">Total Penjualan PKS</div>
            <div class="q-kpi-value text-success">Rp {{ number_format($totalPenjualanPks, 0, ',', '.') }}</div>
            <div class="q-kpi-trend text-muted">Berdasarkan nota timbang PKS</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon q-icon-amber"><i class="fa fa-arrow-circle-down text-danger"></i></span>
            <div class="q-kpi-label">Pembelian TBS & Operasional</div>
            <div class="q-kpi-value text-danger">Rp {{ number_format($totalPembelianTbs + $totalBiayaOperasional, 0, ',', '.') }}</div>
            <div class="q-kpi-trend text-muted">TBS: Rp {{ number_format($totalPembelianTbs, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon"><i class="fa fa-wallet"></i></span>
            <div class="q-kpi-label">Arus Kas Bersih (Cash Flow)</div>
            <div class="q-kpi-value {{ $arusKasBersih < 0 ? 'text-danger' : 'text-success' }}">
                Rp {{ number_format($arusKasBersih, 0, ',', '.') }}
            </div>
            <div class="q-kpi-trend text-muted">Kas masuk PKS - Kas keluar</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Estimasi Laba-Rugi -->
    <div class="col-12 col-lg-6">
        <div class="main-card mb-3 card shadow-sm border-0 h-100">
            <div class="card-header">Laporan Estimasi Laba-Rugi Operasional</div>
            <div class="card-body">
                <table class="table align-middle mb-0" data-client-paginate="10">
                    <tbody>
                        <tr>
                            <td class="fw-semibold">Pendapatan Penjualan TBS ke PKS</td>
                            <td class="text-end fw-bold text-success">+ Rp {{ number_format($totalPenjualanPks, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Beban Pembelian TBS dari Petani</td>
                            <td class="text-end fw-bold text-danger">- Rp {{ number_format($totalPembelianTbs, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="2" class="fw-bold small text-muted text-uppercase">Rincian Biaya Operasional & Upah</td>
                        </tr>
                        @foreach($rincianBiaya as $kategori => $jumlah)
                        <tr>
                            <td class="ps-4 text-muted">{{ $kategori }}</td>
                            <td class="text-end text-danger">- Rp {{ number_format($jumlah, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr>
                            <td class="fw-semibold">Total Biaya Operasional</td>
                            <td class="text-end fw-bold text-danger">- Rp {{ number_format($totalBiayaOperasional, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td class="fw-bolder fs-6">Estimasi Laba / Rugi Bersih</td>
                            <td class="text-end fw-bolder fs-5 {{ $estimasiLabaRugi < 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($estimasiLabaRugi, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Arus Kas (Cash Flow) -->
    <div class="col-12 col-lg-6">
        <div class="main-card mb-3 card shadow-sm border-0 h-100">
            <div class="card-header">Laporan Arus Kas (Cash Flow)</div>
            <div class="card-body d-flex flex-column justify-content-between">
                <table class="table align-middle mb-0" data-client-paginate="10">
                    <tbody>
                        <tr class="table-light">
                            <td colspan="2" class="fw-bold small text-muted text-uppercase">Arus Kas Masuk (Cash In)</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Penerimaan Dana dari PKS</td>
                            <td class="text-end fw-bold text-success">+ Rp {{ number_format($kasMasukPks, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="2" class="fw-bold small text-muted text-uppercase">Arus Kas Keluar (Cash Out)</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Pembayaran ke Petani Mitra</td>
                            <td class="text-end fw-bold text-danger">- Rp {{ number_format($kasKeluarPetani, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Pengeluaran Biaya Operasional & Upah</td>
                            <td class="text-end fw-bold text-danger">- Rp {{ number_format($kasKeluarOperasional, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td class="fw-bolder fs-6">Arus Kas Bersih</td>
                            <td class="text-end fw-bolder fs-5 {{ $arusKasBersih < 0 ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($arusKasBersih, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="alert alert-light border mt-3 mb-0 small text-muted">
                    <strong>Catatan Rekonsiliasi:</strong> Arus Kas menghitung uang tunai/transfer yang sudah benar-benar diterima dari PKS dan dibayarkan ke petani, sedangkan Laba-Rugi menghitung total nilai nota penjualan dikurangi total nilai pasokan dan biaya operasional pada periode terkait.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
