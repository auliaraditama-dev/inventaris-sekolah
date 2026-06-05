<?php

use App\Http\Controllers\BorrowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StockLogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index']);

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/lainnya', function () {return view('lainnya');})->name('lainnya');

    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
        Route::get('/laporan/tahunan', [LaporanController::class, 'tahunan'])->name('laporan.tahunan');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/items', [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/create', [ItemController::class, 'create'])->middleware('role:admin')->name('items.create');
    Route::post('/items', [ItemController::class, 'store'])->middleware('role:admin')->name('items.store');
    Route::get('/items/{item}', [ItemController::class, 'show'])->whereNumber('item')->name('items.show');
    Route::get('/items/{item}/edit', [ItemController::class, 'edit'])->middleware('role:admin')->name('items.edit');
    Route::put('/items/{item}', [ItemController::class, 'update'])->middleware('role:admin')->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->middleware('role:admin')->name('items.destroy');
    Route::get('/api/items', [ItemController::class, 'apiSearch'])->name('api.items.search');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/items-trash', [ItemController::class, 'trash'])->name('items.trash');
    Route::post('/items-restore/{id}', [ItemController::class, 'restore'])->name('items.restore');
    Route::delete('/items-force-delete/{id}', [ItemController::class, 'forceDelete'])->name('items.force-delete');
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('/laporan/bulanan/pdf', [LaporanController::class, 'bulanan'])->name('laporan.bulanan.pdf')->defaults('export', 'pdf');
    Route::get('/laporan/tahunan/pdf', [LaporanController::class, 'tahunan'])->name('laporan.tahunan.pdf')->defaults('export', 'pdf');
});

Route::middleware(['auth', 'role:admin,staff,siswa'])->group(function () {
    Route::resource('borrows', BorrowController::class);
    Route::get('/scan/{qr}', [BorrowController::class, 'scan'])->name('items.scan');
    Route::get('/borrows/{borrow}/pdf', [BorrowController::class, 'generatePdf'])->name('borrows.pdf');
});

Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::patch('/borrows/{borrow}/approve', [BorrowController::class, 'approve'])->name('borrows.approve');
    Route::patch('/borrows/{borrow}/return', [BorrowController::class, 'returnBorrow'])->name('borrows.return');
    Route::patch('/borrows/{borrow}/reject', [BorrowController::class, 'reject'])->name('borrows.reject');

    Route::get('/stock-in', [StockLogController::class, 'stockIn'])->name('stock.in');
    Route::get('/stock-out', [StockLogController::class, 'stockOut'])->name('stock.out');
});

Route::fallback(function () {
    return redirect()->route('dashboard');
});

require __DIR__ . '/auth.php';
