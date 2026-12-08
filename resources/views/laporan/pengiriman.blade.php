@extends('app')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon">
                <i class="pe-7s-graph1 icon-gradient bg-grow-early"></i>
            </div>
            <div>Laporan Rekap Pengiriman & Selisih Timbangan (Rafaksi) PKS
                <div class="page-title-subheading">Evaluasi tonase pengiriman ke pabrik dibandingkan dengan hasil timbang PKS, potongan rafaksi, dan susut/surplus</div>
            </div>
        </div>
        <div class="page-title-actions d-flex gap-2">
            <a href="{{ route('laporan.export-pdf', ['jenis' => 'pengiriman'] + request()->query()) }}" class="btn btn-danger btn-shadow">
                <i class="fa fa-file-pdf me-1"></i> Ekspor PDF
            </a>
            <a href="{{ route('laporan.export-excel', ['jenis' => 'pengiriman'] + request()->query()) }}" class="btn btn-success btn-shadow">
                <i class="fa fa-file-excel me-1"></i> Ekspor Excel (CSV)
            </a>
        </div>
    </div>
</div>

<!-- Filter Card -->
<div class="main-card mb-4 card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('laporan.pengiriman') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">PKS Tujuan</label>
                <select name="pks_id" class="form-select">
                    <option value="">-- Semua PKS --</option>
                    @foreach($pksList as $pks)
                        <option value="{{ $pks->id }}" {{ (string) request('pks_id') === (string) $pks->id ? 'selected' : '' }}>
                            {{ $pks->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Status Pengiriman</label>
                <select name="status_pengiriman" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="dikirim" {{ request('status_pengiriman') === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai_timbang" {{ request('status_pengiriman') === 'selesai_timbang' ? 'selected' : '' }}>Selesai Timbang</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter me-1"></i> Tampilkan
                </button>
                @if(request()->anyFilled(['tanggal_mulai', 'tanggal_selesai', 'pks_id', 'status_pengiriman']))
                    <a href="{{ route('laporan.pengiriman') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- 4 Summary KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-dark">
            <span class="q-kpi-icon"><i class="fa fa-truck"></i></span>
            <div class="q-kpi-label">Total Berat Kirim (Pengepul)</div>
            <div class="q-kpi-value">{{ number_format($totalKirim, 2, ',', '.') }} <span class="fs-6 fw-normal">kg</span></div>
            <div class="q-kpi-trend text-warning">{{ $pengirimanList->total() }} pengiriman</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon q-icon-amber"><i class="fa fa-balance-scale"></i></span>
            <div class="q-kpi-label">Berat Dibayar PKS</div>
            <div class="q-kpi-value">{{ number_format($totalBeratDibayar, 2, ',', '.') }} <span class="fs-6 fw-normal">kg</span></div>
            <div class="q-kpi-trend text-muted">Netto PKS: {{ number_format($totalNettoPks, 2, ',', '.') }} kg</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon"><i class="fa fa-cut"></i></span>
            <div class="q-kpi-label">Total Potongan Rafaksi</div>
            <div class="q-kpi-value text-danger">{{ number_format($totalRafaksi, 2, ',', '.') }} <span class="fs-6 fw-normal">kg</span></div>
            <div class="q-kpi-trend text-muted">Potongan mutu pabrik</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon"><i class="fa fa-exchange-alt"></i></span>
            <div class="q-kpi-label">Total Selisih Berat</div>
            <div class="q-kpi-value {{ $totalSelisihBerat < 0 ? 'text-danger' : 'text-success' }}">
                {{ $totalSelisihBerat >= 0 ? '+' : '' }}{{ number_format($totalSelisihBerat, 2, ',', '.') }} <span class="fs-6 fw-normal">kg</span>
            </div>
            <div class="q-kpi-trend text-muted">Nilai Jual: Rp {{ number_format($totalNilaiPenjualan, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="main-card mb-3 card shadow-sm border-0">
    <div class="card-header">Rincian Pengiriman & Selisih Timbangan PKS</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Tanggal Kirim</th>
                        <th>PKS Tujuan</th>
                        <th>Armada & Sopir</th>
                        <th class="text-end">Berat Kirim (kg)</th>
                        <th class="text-end">Netto PKS (kg)</th>
                        <th class="text-end">Rafaksi (kg)</th>
                        <th class="text-end">Berat Dibayar (kg)</th>
                        <th class="text-center">Selisih Berat</th>
                        <th class="text-end">Nilai Penjualan</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengirimanList as $row)
                    @php $p = $row['pengiriman']; @endphp
                    <tr>
                        <td class="text-center text-muted">{{ $pengirimanList->firstItem() + $loop->index }}</td>
                        <td>{{ $p->tanggal_kirim->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $p->pks->nama ?? '-' }}</td>
                        <td>
                            <div>{{ $p->kendaraan }}</div>
                            <div class="small text-muted">{{ $p->sopir }}</div>
                        </td>
                        <td class="text-end fw-semibold">{{ number_format($row['total_kirim'], 2, ',', '.') }}</td>
                        <td class="text-end">{{ $row['netto_pks'] !== null ? number_format($row['netto_pks'], 2, ',', '.') : '-' }}</td>
                        <td class="text-end text-danger">{{ $row['rafaksi'] !== null ? number_format($row['rafaksi'], 2, ',', '.') : '-' }}</td>
                        <td class="text-end fw-bold">{{ $row['berat_dibayar'] !== null ? number_format($row['berat_dibayar'], 2, ',', '.') : '-' }}</td>
                        <td class="text-center">
                            @if($row['selisih_berat'] === null)
                                <span class="text-muted small">-</span>
                            @elseif($row['selisih_berat'] < 0)
                                <span class="badge bg-danger">{{ number_format($row['selisih_berat'], 2, ',', '.') }} kg</span>
                            @elseif($row['selisih_berat'] > 0)
                                <span class="badge bg-success">+{{ number_format($row['selisih_berat'], 2, ',', '.') }} kg</span>
                            @else
                                <span class="badge bg-secondary">0,00 kg</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-success">
                            {{ $row['nilai_penjualan'] !== null ? 'Rp ' . number_format($row['nilai_penjualan'], 0, ',', '.') : '-' }}
                        </td>
                        <td class="text-center">
                            @if($p->status_pengiriman === 'selesai_timbang')
                                <span class="badge bg-success">Selesai Timbang</span>
                            @else
                                <span class="badge bg-warning text-dark">Dikirim</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center text-muted py-4">Tidak ada data pengiriman PKS untuk filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($pengirimanList->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="4" class="text-end">Total:</td>
                        <td class="text-end">{{ number_format($totalKirim, 2, ',', '.') }} kg</td>
                        <td class="text-end">{{ number_format($totalNettoPks, 2, ',', '.') }} kg</td>
                        <td class="text-end text-danger">{{ number_format($totalRafaksi, 2, ',', '.') }} kg</td>
                        <td class="text-end">{{ number_format($totalBeratDibayar, 2, ',', '.') }} kg</td>
                        <td class="text-center {{ $totalSelisihBerat < 0 ? 'text-danger' : 'text-success' }}">
                            {{ $totalSelisihBerat >= 0 ? '+' : '' }}{{ number_format($totalSelisihBerat, 2, ',', '.') }} kg
                        </td>
                        <td class="text-end text-success">Rp {{ number_format($totalNilaiPenjualan, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
        {{ $pengirimanList->onEachSide(1)->links() }}
    </div>
</div>
@endsection
