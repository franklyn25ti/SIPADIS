<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BiayaOperasionalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HargaBeliController;
use App\Http\Controllers\HasilTimbangPksController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PasokanTbsController;
use App\Http\Controllers\PembayaranPetaniController;
use App\Http\Controllers\PenerimaanPksController;
use App\Http\Controllers\PengirimanTbsController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\PksPembeliController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('petani', PetaniController::class);
    Route::resource('pks-pembeli', PksPembeliController::class);
    Route::resource('pasokan-tbs', PasokanTbsController::class);
    Route::resource('pengiriman-tbs', PengirimanTbsController::class);
    Route::resource('hasil-timbang-pks', HasilTimbangPksController::class);

    Route::middleware('role:pemilik')->group(function () {
        Route::resource('harga-beli', HargaBeliController::class);
        Route::resource('pembayaran-petani', PembayaranPetaniController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::get('penerimaan-pks', [PenerimaanPksController::class, 'index'])->name('penerimaan-pks.index');
        Route::get('penerimaan-pks/{hasil_timbang_pks}/edit', [PenerimaanPksController::class, 'edit'])->name('penerimaan-pks.edit');
        Route::put('penerimaan-pks/{hasil_timbang_pks}', [PenerimaanPksController::class, 'update'])->name('penerimaan-pks.update');
        Route::post('penerimaan-pks/{hasil_timbang_pks}/reset', [PenerimaanPksController::class, 'reset'])->name('penerimaan-pks.reset');
        Route::resource('biaya-operasional', BiayaOperasionalController::class)->except(['show']);

        Route::get('laporan/pasokan', [LaporanController::class, 'pasokan'])->name('laporan.pasokan');
        Route::get('laporan/pengiriman', [LaporanController::class, 'pengiriman'])->name('laporan.pengiriman');
        Route::get('laporan/laba-rugi', [LaporanController::class, 'labaRugi'])->name('laporan.laba-rugi');
        Route::get('laporan/{jenis}/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
        Route::get('laporan/{jenis}/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
    });
});
