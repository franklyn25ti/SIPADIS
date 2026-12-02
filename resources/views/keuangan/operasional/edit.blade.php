@extends('app')

@section('content')
<div class="main-card mb-3 card shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Edit Biaya Operasional & Upah</span>
        <a href="{{ route('biaya-operasional.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i> Kembali
        </a>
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

        <form action="{{ route('biaya-operasional.update', $biaya->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Pengeluaran <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $biaya->tanggal->toDateString()) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kategori Pengeluaran <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select" required>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $biaya->kategori) === $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Nominal Biaya <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" step="0.01" min="0.01" name="jumlah" class="form-control" value="{{ old('jumlah', $biaya->jumlah) }}" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $biaya->keterangan) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Bukti Nota / Struk Transaksi</label>
                @if($biaya->bukti_transaksi)
                    <div class="p-3 rounded-3 border bg-light mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <i class="fa fa-paperclip text-success me-1"></i>
                            <span class="small fw-semibold">Bukti tersimpan saat ini:</span>
                            <a href="{{ asset('storage/' . $biaya->bukti_transaksi) }}" target="_blank" rel="noopener" class="ms-1 fw-bold text-primary">
                                Lihat File Bukti
                            </a>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" name="hapus_bukti" value="1" id="hapus_bukti">
                            <label class="form-check-label small text-danger fw-semibold" for="hapus_bukti">
                                Hapus bukti saat ini
                            </label>
                        </div>
                    </div>
                @endif
                <input type="file" name="bukti_transaksi" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
                <small class="text-muted">Unggah file baru jika ingin mengganti bukti (JPG, PNG, WEBP, atau PDF, maks 4 MB).</small>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save me-1"></i> Perbarui Biaya Operasional
                </button>
                <a href="{{ route('biaya-operasional.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
