<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatatLimbahController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisLimbahController;
use App\Http\Controllers\KelolaAkunController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ManajerDetailController;
use App\Http\Controllers\ManajerStokController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PenjualanController;
use App\Http\Middleware\PastikanAdmin;
use Illuminate\Support\Facades\Route;

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Operator
    Route::middleware('role:operator')->group(function () {
        Route::get('/catat-limbah', [CatatLimbahController::class, 'index'])->name('catat-limbah');
        Route::post('/catat-limbah/limbah', [CatatLimbahController::class, 'simpanLimbah'])->name('catat-limbah.limbah');
        Route::put('/catat-limbah/limbah/{limbahHarian}', [CatatLimbahController::class, 'updateLimbah'])->name('catat-limbah.limbah.update');
        Route::delete('/catat-limbah/limbah/{limbahHarian}', [CatatLimbahController::class, 'hapusLimbah'])->name('catat-limbah.limbah.destroy');
        Route::post('/catat-limbah/tbs', [CatatLimbahController::class, 'simpanTbs'])->name('catat-limbah.tbs');
        Route::get('/penjualan-keluar', [PenjualanController::class, 'index'])->name('penjualan-keluar');
        Route::post('/penjualan-keluar', [PenjualanController::class, 'store'])->name('penjualan.store');
        Route::put('/penjualan-keluar/{penjualan}', [PenjualanController::class, 'update'])->name('penjualan.update');
        Route::delete('/penjualan-keluar/{penjualan}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
        Route::get('/stok', fn () => view('operator.stok'))->name('stok');
        Route::get('/pembeli', [PembeliController::class, 'index'])->name('pembeli');
        Route::post('/pembeli', [PembeliController::class, 'store'])->name('pembeli.store');
        Route::put('/pembeli/{pembeli}', [PembeliController::class, 'update'])->name('pembeli.update');
        Route::delete('/pembeli/{pembeli}', [PembeliController::class, 'destroy'])->name('pembeli.destroy');
    });

    // Khusus Manajer
    Route::middleware('role:manajer')->group(function () {
        Route::get('/manajer/detail', [ManajerDetailController::class, 'index'])->name('manajer.detail');
        Route::get('/manajer/stok', [ManajerStokController::class, 'index'])->name('manajer.stok');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');
    });

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('pengguna', PenggunaController::class)->except(['show', 'destroy']);
        Route::patch('pengguna/{pengguna}/status', [PenggunaController::class, 'toggleStatus'])->name('pengguna.status');

        Route::resource('jenis-limbah', JenisLimbahController::class)
            ->except('show')
            ->parameters(['jenis-limbah' => 'jenisLimbah']);

        // Dashboard, Log Aktivitas, dan Data Pembeli (menu admin)
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('log-aktivitas', [AdminDashboardController::class, 'log'])->name('log-aktivitas.index');
            Route::get('pembeli', [AdminDashboardController::class, 'pembeli'])->name('pembeli.index');
        });
    });
});

Route::middleware(['auth', PastikanAdmin::class])
    ->prefix('admin/kelola-akun')
    ->name('admin.kelola-akun.')
    ->group(function () {
        Route::get('/', [KelolaAkunController::class, 'index'])->name('index');
        Route::post('/', [KelolaAkunController::class, 'store'])->name('store');
        Route::patch('/{user}/status', [KelolaAkunController::class, 'ubahStatus'])->name('status');
    });
