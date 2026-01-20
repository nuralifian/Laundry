<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/orders/pilih-paket', [OrderController::class, 'pilihPaket'])->name('orders.pilih');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{pesanan}', [TransaksiController::class, 'show'])->name('transaksi.show');

    Route::patch('/transaksi/{pesanan}/status', [TransaksiController::class, 'updateStatus'])
        ->name('transaksi.status');

    Route::post('/transaksi/{pesanan}/pembayaran', [TransaksiController::class, 'storePembayaran'])
        ->name('transaksi.pembayaran');
    Route::get('/transaksi/{pesanan}/struk', [TransaksiController::class, 'struk'])
        ->name('transaksi.struk');


    Route::resource('/paket', PaketController::class)->except(['show']);

    // Tambahkan ini:
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('karyawan', KaryawanController::class)->except(['show']);
    });
});

require __DIR__ . '/auth.php';
