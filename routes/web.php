<?php

use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\Admin\RenterController as AdminRenterController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;



// =========================================================
// PUBLIC ROUTES (Landing page & halaman pelanggan)
// =========================================================
Route::prefix('/')->name('public.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/mobil', [CarController::class, 'index'])->name('cars.index');
    Route::get('/mobil/{car}', [CarController::class, 'show'])->name('cars.show');
    Route::get('/sewa/{car}', [RentalController::class, 'create'])->name('rentals.create');
    Route::post('/sewa', [RentalController::class, 'store'])->name('rentals.store');
    Route::get('/payment/{rental}', [RentalController::class, 'payment'])->name('payment');
    Route::view('/tentang-kami', 'about')->name('about');
    Route::post('/payment/{rental}', [RentalController::class, 'paymentStore'])->name('payment.store');
});

// =========================================================
// ADMIN ROUTES (Dashboard & manajemen data)
// Catatan: middleware auth belum dipasang - akan ditambahkan
// terpisah kalau sistem login admin dibutuhkan (mis. Laravel Breeze).
// =========================================================
Route::prefix('drivex-hq')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('mobil', AdminCarController::class);
    Route::resource('penyewa', AdminRenterController::class);
    Route::resource('transaksi', AdminRentalController::class);
    Route::post('transaksi/{transaksi}/verify', [AdminRentalController::class, 'verifyPayment'])
        ->name('transaksi.verify');
    Route::post('transaksi/{transaksi}/reject', [AdminRentalController::class, 'rejectPayment'])
        ->name('transaksi.reject');
    // Route::get('laporan', [ReportController::class, 'index'])->name('laporan'); // Tahap berikutnya

    // =========================================================
    // PENGEMBALIAN ROUTES — sekarang bagian dari admin
    // URL akhir: /admin/pengembalian
    // Nama route akhir: admin.pengembalian.*
    // =========================================================
    Route::controller(PengembalianController::class)
        ->prefix('pengembalian')
        ->name('pengembalian.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/riwayat', 'riwayat')->name('riwayat');
            Route::get('/riwayat/{rental}', 'detailRiwayat')->name('riwayat.detail');
            Route::get('/export/excel', 'exportExcel')->name('export.excel');
            Route::get('/{rental}', 'show')->name('detail');
            Route::post('/{rental}', 'store')->name('proses');
            Route::get('/{rental}/cetak', 'cetak')->name('cetak');
            Route::post('/{rental}/perpanjang', 'perpanjang')->name('perpanjang');
        });
});

Route::view('/syarat-ketentuan', 'terms')->name('terms');
Route::view('/kebijakan-privasi', 'privacy')->name('privacy');
Route::view('/faq', 'faq')->name('faq');
Route::post('/hubungi-kami', [ContactController::class, 'store'])
    ->name('contact.store');
Route::view('/hubungi-kami', 'contact')
    ->name('public.contact');