@extends('layouts.app')

@section('title', 'Ubah Profil - SIPADIS')

@section('content')
    <div class="app-page-title">
        <div class="page-title-wrapper">
            <div class="page-title-heading">
                <div class="page-title-icon">
                    <i class="fa fa-user-edit"></i>
                </div>
                <div>
                    Pengaturan Profil Akun
                    <div class="page-title-subheading">Ubah foto profil dan nama tampilan akun Anda</div>
                </div>
            </div>
            <div class="page-title-actions">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="fa fa-exclamation-triangle me-2"></i>Gagal menyimpan perubahan:</strong>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="main-card mb-3 card">
                <div class="card-header">Informasi & Foto Profil</div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-4 pb-4 mb-4 border-bottom">
                            <img
                                id="previewFotoProfil"
                                src="{{ $user->foto_profil_url }}"
                                alt="Foto Profil {{ $user->name }}"
                                class="flex-shrink-0"
                                style="width: 96px; height: 96px; object-fit: cover; border-radius: 50%; border: 2px solid #e5e7eb;"
                            >
                            <div class="flex-grow-1 w-100">
                                <label for="inputFotoProfil" class="form-label fw-semibold">Foto Profil</label>
                                <input
                                    type="file"
                                    name="foto_profil"
                                    id="inputFotoProfil"
                                    class="form-control @error('foto_profil') is-invalid @enderror"
                                    accept="image/jpeg,image/png,image/webp"
                                >
                                <div class="form-text">Format JPG, PNG, atau WEBP (maks. 2 MB).</div>

                                @if($user->foto_profil)
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapusFotoCheck">
                                        <label class="form-check-label text-danger small" for="hapusFotoCheck">
                                            Hapus foto kustom (kembali ke foto bawaan)
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="inputNama" class="form-label fw-semibold">Nama Tampilan <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="name"
                                id="inputNama"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
                                maxlength="100"
                                required
                            >
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label text-muted small mb-1">Username</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->username }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small mb-1">Email</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->email }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small mb-1">Peran</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->isPemilik() ? 'Pemilik Usaha (Admin)' : 'Petugas Operasional' }}" readonly>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-q-dark">
                                <i class="fa fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputFoto = document.getElementById('inputFotoProfil');
        const previewImg = document.getElementById('previewFotoProfil');
        const hapusCheck = document.getElementById('hapusFotoCheck');

        if (inputFoto && previewImg) {
            inputFoto.addEventListener('change', function (e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                if (hapusCheck) {
                    hapusCheck.checked = false;
                }

                const reader = new FileReader();
                reader.onload = function (evt) {
                    if (evt.target && evt.target.result) {
                        previewImg.src = evt.target.result;
                    }
                };
                reader.readAsDataURL(file);
            });
        }
    });
</script>
@endpush
