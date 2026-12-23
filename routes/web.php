<?php

// Router mencocokan pansangan HTTPS Method + Path

use App\Http\Controllers\Barang;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\Margin;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\Satuan;
use App\Http\Controllers\StokController;
use App\Http\Controllers\Vendor;
use Illuminate\Support\Facades\Route;

// Route Get untuk Menampilkan Log In
Route::get('/', [LoginController::class, 'create'])->name('login');

// Route Post untuk Mengirim data Log In
Route::post('/', [LoginController::class, 'store'])->name('login.store');

// Route post untuk Log Out
Route::post('logout', [LogoutController::class, 'logout'])
    ->middleware('auth.session')->name('logout');

// Route Page Utama setelah Pengguna Log In
// Menambahkan MIDDLEWARE RequireLogin agar Page Hanya bisa Diakses
// Apabila Pengguna sudah LOG IN
Route::middleware('auth.session')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // MASTER DATA
    // Barang
    // a. View
    Route::get('/master-data/barang', [Barang::class, 'index'])->name('barang');
    // b. view barang-create
    Route::get('/master-data/barang/create', [Barang::class, 'viewCreate'])->name('barang.viewCreate');
    Route::post('/master-data/barang/create', [Barang::class, 'create'])->name('barang.create');
    // c. update & delete
    Route::put('/master-data/barang/update/{id}', [Barang::class, 'update'])->name('barang.update');
    Route::delete('/master-data/barang/delete/{id}', [Barang::class, 'delete'])->name('barang.delete');

    // Margin
    // a. view
    Route::get('/master-data/margin', [Margin::class, 'index'])->name('margin');
    // b. view margin-create
    Route::get('/master-data/margin/create', [Margin::class, 'viewCreate'])->name('margin.viewCreate');
    // c. post create margin
    Route::post('/master-data/margin/create', [Margin::class, 'create'])->name('margin.create');
    // d. update & delete
    Route::put('/master-data/margin/update/{id}', [Margin::class, 'update'])->name('margin.update');
    Route::delete('/master-data/margin/delete/{id}', [Margin::class, 'delete'])->name('margin.delete');

    // Satuan
    // a. view
    Route::get('/master-data/satuan', [Satuan::class, 'index'])->name('satuan');
    // b. view satuan-create
    Route::get('master-data/satuan/create', [Satuan::class, 'viewCreate'])->name('satuan.viewCreate');
    // c. post create satuan
    Route::post('/master-data/satuan/create', [Satuan::class, 'create'])->name('satuan.create');
    // d. update & delete
    Route::put('/master-data/satuan/update/{id}', [Satuan::class, 'update'])->name('satuan.update');
    Route::delete('/master-data/satuan/delete/{id}', [Satuan::class, 'delete'])->name('satuan.delete');

    // Vendor
    // a. view
    Route::get('/master-data/vendor', [Vendor::class, 'index'])->name('vendor');
    // b. view vendor-create
    Route::get('/master-data/vendor/create', [Vendor::class, 'viewCreate'])->name('vendor.viewCreate');
    // c. post create vendor
    Route::post('/master-data/vendor/create', [Vendor::class, 'create'])->name('vendor.create');
    // d. update & delete
    Route::put('/master-data/vendor/update/{id}', [Vendor::class, 'update'])->name('vendor.update');
    Route::delete('/master-data/vendor/delete/{id}', [Vendor::class, 'delete'])->name('vendor.delete');

    // TRANSAKSI
    // Pengadaan
    // a. view daftar
    Route::get('/transaksi/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan');
    // b. view create header
    Route::get('/transaksi/pengadaan/create', [PengadaanController::class, 'viewCreate'])->name('pengadaan.viewCreate');
    Route::post('/transaksi/pengadaan/create', [PengadaanController::class, 'create'])->name('pengadaan.create');
    // c. halaman detail (kelola item)
    Route::get('/transaksi/pengadaan/{id}', [PengadaanController::class, 'show'])->name('pengadaan.show')
        ->whereNumber('id');
    // d. ubah status & hapus header
    Route::put('/transaksi/pengadaan/status/{id}', [PengadaanController::class, 'updateStatus'])->name('pengadaan.updateStatus')
        ->whereNumber('id');
    Route::delete('/transaksi/pengadaan/delete/{id}', [PengadaanController::class, 'delete'])->name('pengadaan.delete');
    // e. item (detail) pengadaan
    Route::post('/transaksi/pengadaan/{id}/detail', [PengadaanController::class, 'createDetail'])->name('pengadaan.detail.create')
        ->whereNumber('id');
    Route::put('/transaksi/pengadaan/detail/{iddetail}', [PengadaanController::class, 'updateDetail'])->name('pengadaan.detail.update')
        ->whereNumber('iddetail');
    Route::delete('/transaksi/pengadaan/detail/{iddetail}', [PengadaanController::class, 'deleteDetail'])->name('pengadaan.detail.delete')
        ->whereNumber('iddetail');

    // Penerimaan
    // a. view daftar
    Route::get('/transaksi/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan');
    // b. view create header
    Route::get('/transaksi/penerimaan/create', [PenerimaanController::class, 'viewCreate'])->name('penerimaan.viewCreate');
    Route::post('/transaksi/penerimaan/create', [PenerimaanController::class, 'create'])->name('penerimaan.create');
    // c. halaman detail (kelola item)
    Route::get('/transaksi/penerimaan/{id}', [PenerimaanController::class, 'show'])->name('penerimaan.show')
        ->whereNumber('id');
    // d. ubah petugas, batalkan, hapus
    Route::put('/transaksi/penerimaan/petugas/{id}', [PenerimaanController::class, 'updatePetugas'])->name('penerimaan.petugas')
        ->whereNumber('id');
    Route::put('/transaksi/penerimaan/status/{id}', [PenerimaanController::class, 'updateStatus'])->name('penerimaan.updateStatus')
        ->whereNumber('id');
    Route::delete('/transaksi/penerimaan/delete/{id}', [PenerimaanController::class, 'delete'])->name('penerimaan.delete');
    // e. item (detail) penerimaan
    Route::post('/transaksi/penerimaan/{id}/detail', [PenerimaanController::class, 'createDetail'])->name('penerimaan.detail.create')
        ->whereNumber('id');

    // Retur
    // a. view daftar
    Route::get('/transaksi/retur', [ReturController::class, 'index'])->name('retur');
    // b. view create header
    Route::get('/transaksi/retur/create', [ReturController::class, 'viewCreate'])->name('retur.viewCreate');
    Route::post('/transaksi/retur/create', [ReturController::class, 'create'])->name('retur.create');
    // c. halaman detail (kelola item retur)
    Route::get('/transaksi/retur/{id}', [ReturController::class, 'show'])->name('retur.show')
        ->whereNumber('id');
    // d. item (detail) retur
    Route::post('/transaksi/retur/{id}/detail', [ReturController::class, 'createDetail'])->name('retur.detail.create')
        ->whereNumber('id');

    // Penjualan
    // a. view daftar
    Route::get('/transaksi/penjualan', [PenjualanController::class, 'index'])->name('penjualan');
    // b. view create header
    Route::get('/transaksi/penjualan/create', [PenjualanController::class, 'viewCreate'])->name('penjualan.viewCreate');
    Route::post('/transaksi/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    // c. halaman detail (kelola item)
    Route::get('/transaksi/penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show')
        ->whereNumber('id');
    // d. item (detail) penjualan
    Route::post('/transaksi/penjualan/{id}/detail', [PenjualanController::class, 'createDetail'])->name('penjualan.detail.create')
        ->whereNumber('id');
    // e. hapus header penjualan (hanya yang belum punya item)
    Route::delete('/transaksi/penjualan/delete/{id}', [PenjualanController::class, 'delete'])->name('penjualan.delete');

    // Stok
    Route::get('/stok', [StokController::class, 'index'])->name('stok');

    // PELAPORAN
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    // LOGOUT

});
