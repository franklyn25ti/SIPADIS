@extends('app')

@section('content')
<div class="main-card mb-3 card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Konfirmasi Penerimaan Dana Penjualan dari PKS</span>
        <span class="badge bg-primary">{{ $nota->no_nota_timbang }}</span>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-md-4 mb-2">
                <label class="form-label small text-muted mb-1">Pabrik Tujuan (PKS)</label>
                <input type="text" class="form-control bg-light fw-semibold" value="{{ $nota->pengiriman?->pks?->nama ?? '-' }}" readonly>
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label small text-muted mb-1">Berat Dibayar PKS</label>
                <input type="text" class="form-control bg-light" value="{{ number_format($nota->berat_dibayar, 2, ',', '.') }} kg" readonly>
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label small text-muted mb-1">Harga Jual PKS</label>
                <input type="text" class="form-control bg-light" value="Rp {{ number_format($nota->harga_jual, 0, ',', '.') }} / kg" readonly>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold text-success">Total Dana Diterima dari PKS (Keseluruhan)</label>
            <div class="input-group">
                <span class="input-group-text bg-light fw-bold text-success">Rp</span>
                <input type="text" class="form-control bg-light fw-bold text-success fs-5" value="{{ number_format($nota->nilai_penjualan, 0, ',', '.') }}" readonly>
            </div>
            <small class="text-muted">Pembayaran dari PKS dicatat penuh sesuai total nilai penjualan pada nota timbang.</small>
        </div>

        <hr>

        <form action="{{ route('penerimaan-pks.update', $nota->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Terima Dana <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_terima_dana" class="form-control" value="{{ old('tanggal_terima_dana', now()->toDateString()) }}" required>
                </div>
            </div>

            <div class="mt-2">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-check me-1"></i> Konfirmasi Dana Diterima
                </button>
                <a href="{{ route('penerimaan-pks.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
