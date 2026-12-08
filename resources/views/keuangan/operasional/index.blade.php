@extends('app')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon">
                <i class="pe-7s-note2 icon-gradient bg-grow-early"></i>
            </div>
            <div>Biaya Operasional & Upah Tenaga Kerja
                <div class="page-title-subheading">Pencatatan pengeluaran upah sopir, buruh bongkar muat, BBM, dan perawatan armada</div>
            </div>
        </div>
        <div class="page-title-actions">
            <a href="{{ route('biaya-operasional.create') }}" class="btn btn-success btn-shadow">
                <i class="fa fa-plus me-1"></i> Catat Biaya Operasional
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Ringkasan KPI -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="q-kpi-card q-kpi-dark">
            <div class="d-flex justify-content-between align-items-start">
                <span class="q-kpi-icon"><i class="fa fa-receipt"></i></span>
                <span class="badge bg-warning">Pengeluaran</span>
            </div>
            <div class="q-kpi-label">Total Biaya Operasional</div>
            <div class="q-kpi-value">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</div>
            <div class="q-kpi-trend text-warning">
                <i class="fa fa-list"></i>
                <span>{{ $biayaList->total() }} transaksi tercatat</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="q-kpi-card q-kpi-light">
            <div class="d-flex justify-content-between align-items-start">
                <span class="q-kpi-icon q-icon-amber"><i class="fa fa-users-cog"></i></span>
            </div>
            <div class="q-kpi-label">Total Upah Sopir & Buruh</div>
            <div class="q-kpi-value">Rp {{ number_format($totalUpah, 0, ',', '.') }}</div>
            <div class="q-kpi-trend text-muted">
                <span>Ongkos angkut & bongkar muat</span>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="q-kpi-card q-kpi-light">
            <div class="d-flex justify-content-between align-items-start">
                <span class="q-kpi-icon"><i class="fa fa-gas-pump"></i></span>
            </div>
            <div class="q-kpi-label">Total BBM & Perawatan Armada</div>
            <div class="q-kpi-value">Rp {{ number_format($totalBbmPerawatan, 0, ',', '.') }}</div>
            <div class="q-kpi-trend text-muted">
                <span>Bahan bakar & biaya lain-lain</span>
            </div>
        </div>
    </div>
</div>

<div class="main-card mb-3 card shadow-sm border-0">
    <div class="card-header">Riwayat Biaya Operasional</div>
    <div class="card-body">
        <form action="{{ route('biaya-operasional.index') }}" method="GET" class="row g-2 mb-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Filter Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter me-1"></i> Filter
                </button>
                @if(request()->anyFilled(['tanggal_mulai', 'tanggal_selesai', 'kategori']))
                    <a href="{{ route('biaya-operasional.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                <thead>
                    <tr>
                        <th class="text-center">#</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-end">Jumlah (Rp)</th>
                        <th class="text-center">Bukti Nota/Struk</th>
                        <th>Dicatat Oleh</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($biayaList as $item)
                    <tr>
                        <td class="text-center text-muted">{{ $biayaList->firstItem() + $loop->index }}</td>
                        <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                        <td>
                            @if($item->kategori === 'Bahan Bakar (BBM)')
                                <span class="badge bg-warning text-dark">{{ $item->kategori }}</span>
                            @elseif($item->kategori === 'Perawatan Armada & Lain-lain')
                                <span class="badge bg-info">{{ $item->kategori }}</span>
                            @else
                                <span class="badge bg-primary">{{ $item->kategori }}</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $item->keterangan ?? '-' }}</td>
                        <td class="text-end fw-bold text-danger">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($item->bukti_transaksi)
                                <a href="{{ asset('storage/' . $item->bukti_transaksi) }}" target="_blank" rel="noopener" class="badge bg-success text-decoration-none">
                                    <i class="fa fa-paperclip me-1"></i> Lihat Bukti
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $item->user->name ?? '-' }}</td>
                        <td class="text-center q-action-cell">
                            <div class="q-action-group">
                                <a href="{{ route('biaya-operasional.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('biaya-operasional.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus catatan biaya operasional tanggal {{ $item->tanggal->format('d/m/Y') }} ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data biaya operasional tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
                @if($biayaList->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="4" class="text-end">Total Biaya Operasional:</td>
                        <td class="text-end text-danger">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
        {{ $biayaList->onEachSide(1)->links() }}
    </div>
</div>
@endsection
