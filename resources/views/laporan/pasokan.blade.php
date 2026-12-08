@extends('app')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon">
                <i class="pe-7s-graph2 icon-gradient bg-grow-early"></i>
            </div>
            <div>Laporan Rekap Pasokan & Pembelian per Petani
                <div class="page-title-subheading">Rekapitulasi pasokan Tandan Buah Segar (TBS), nilai pembelian, pembayaran, dan sisa tagihan petani</div>
            </div>
        </div>
        <div class="page-title-actions d-flex gap-2">
            <a href="{{ route('laporan.export-pdf', ['jenis' => 'pasokan'] + request()->query()) }}" class="btn btn-danger btn-shadow">
                <i class="fa fa-file-pdf me-1"></i> Ekspor PDF
            </a>
            <a href="{{ route('laporan.export-excel', ['jenis' => 'pasokan'] + request()->query()) }}" class="btn btn-success btn-shadow">
                <i class="fa fa-file-excel me-1"></i> Ekspor Excel (CSV)
            </a>
        </div>
    </div>
</div>

<!-- Filter Card -->
<div class="main-card mb-4 card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('laporan.pasokan') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Petani Mitra</label>
                <select name="petani_id" class="form-select">
                    <option value="">-- Semua Petani --</option>
                    @foreach($petaniList as $petani)
                        <option value="{{ $petani->id }}" {{ (string) request('petani_id') === (string) $petani->id ? 'selected' : '' }}>
                            {{ $petani->nama_petani }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small text-muted mb-1">Status Pembayaran</label>
                <select name="status_pembayaran" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="belum_dibayar" {{ request('status_pembayaran') === 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                    <option value="dibayar_sebagian" {{ request('status_pembayaran') === 'dibayar_sebagian' ? 'selected' : '' }}>Dibayar Sebagian</option>
                    <option value="lunas" {{ request('status_pembayaran') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter me-1"></i> Tampilkan
                </button>
                @if(request()->anyFilled(['tanggal_mulai', 'tanggal_selesai', 'petani_id', 'status_pembayaran']))
                    <a href="{{ route('laporan.pasokan') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- 4 Summary KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-dark">
            <span class="q-kpi-icon"><i class="fa fa-weight-hanging"></i></span>
            <div class="q-kpi-label">Total Tonase Pasokan</div>
            <div class="q-kpi-value">{{ number_format($totalBerat, 2, ',', '.') }} <span class="fs-6 fw-normal">kg</span></div>
            <div class="q-kpi-trend text-warning">{{ $pasokanList->total() }} transaksi tercatat</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon q-icon-amber"><i class="fa fa-shopping-bag"></i></span>
            <div class="q-kpi-label">Total Nilai Pembelian</div>
            <div class="q-kpi-value">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</div>
            <div class="q-kpi-trend text-muted">Akumulasi pembelian TBS</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon"><i class="fa fa-check-circle"></i></span>
            <div class="q-kpi-label">Total Sudah Dibayar</div>
            <div class="q-kpi-value text-success">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</div>
            <div class="q-kpi-trend text-success">Pembayaran ke petani</div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="q-kpi-card q-kpi-light">
            <span class="q-kpi-icon"><i class="fa fa-clock"></i></span>
            <div class="q-kpi-label">Sisa Tagihan Petani</div>
            <div class="q-kpi-value text-danger">Rp {{ number_format($totalSisaTagihan, 0, ',', '.') }}</div>
            <div class="q-kpi-trend text-muted">Menunggu pelunasan</div>
        </div>
    </div>
</div>

<!-- Rekap per Petani -->
<div class="main-card mb-4 card shadow-sm border-0">
    <div class="card-header">Rekapitulasi Pembelian per Petani</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Nama Petani</th>
                        <th class="text-center">Jumlah Pasokan</th>
                        <th class="text-end">Total Berat (kg)</th>
                        <th class="text-end">Total Pembelian</th>
                        <th class="text-end">Sudah Dibayar</th>
                        <th class="text-end">Sisa Tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapPerPetani as $rekap)
                    <tr>
                        <td class="text-center text-muted">{{ $rekapPerPetani->firstItem() + $loop->index }}</td>
                        <td class="fw-bold">{{ $rekap['nama_petani'] }}</td>
                        <td class="text-center">{{ $rekap['jumlah_transaksi'] }}x</td>
                        <td class="text-end fw-semibold">{{ number_format($rekap['total_berat'], 2, ',', '.') }} kg</td>
                        <td class="text-end">Rp {{ number_format($rekap['total_pembelian'], 0, ',', '.') }}</td>
                        <td class="text-end text-success">Rp {{ number_format($rekap['total_dibayar'], 0, ',', '.') }}</td>
                        <td class="text-end fw-bold {{ $rekap['sisa_tagihan'] > 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($rekap['sisa_tagihan'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data rekap petani untuk filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $rekapPerPetani->onEachSide(1)->links() }}
    </div>
</div>

<!-- Rincian Transaksi Pasokan -->
<div class="main-card mb-3 card shadow-sm border-0">
    <div class="card-header">Rincian Pasokan TBS</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="align-middle mb-0 table table-borderless table-striped table-hover">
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
                        <th class="text-center">Status Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasokanList as $item)
                    <tr>
                        <td class="text-center text-muted">{{ $pasokanList->firstItem() + $loop->index }}</td>
                        <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td class="fw-semibold">{{ $item->petani->nama_petani ?? '-' }}</td>
                        <td class="text-end fw-bold">{{ number_format($item->berat_netto, 2, ',', '.') }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($item->nilai_pembelian, 0, ',', '.') }}</td>
                        <td class="text-end text-success">Rp {{ number_format($item->total_dibayar, 0, ',', '.') }}</td>
                        <td class="text-end text-danger">Rp {{ number_format($item->sisa_tagihan, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($item->status_pembayaran === 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($item->status_pembayaran === 'dibayar_sebagian')
                                <span class="badge bg-warning text-dark">Dibayar Sebagian</span>
                            @else
                                <span class="badge bg-danger">Belum Dibayar</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Tidak ada data pasokan TBS.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($pasokanList->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end">Total:</td>
                        <td class="text-end">{{ number_format($totalBerat, 2, ',', '.') }} kg</td>
                        <td></td>
                        <td class="text-end">Rp {{ number_format($totalPembelian, 0, ',', '.') }}</td>
                        <td class="text-end text-success">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</td>
                        <td class="text-end text-danger">Rp {{ number_format($totalSisaTagihan, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
        {{ $pasokanList->onEachSide(1)->links() }}
    </div>
</div>
@endsection
