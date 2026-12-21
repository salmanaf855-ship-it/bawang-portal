<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PriceController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {

    // Auth
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Protected
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', ProductController::class)->except(['show']);

        // Riwayat harga — harus di atas resource prices
        Route::get('prices/history', [PriceController::class, 'historyIndex'])->name('prices.history');
        Route::get('prices/history/create', [PriceController::class, 'historyCreate'])->name('prices.history.create');
        Route::post('prices/history', [PriceController::class, 'historyStore'])->name('prices.history.store');
        Route::get('prices/history/{history}/edit', [PriceController::class, 'historyEdit'])->name('prices.history.edit');
        Route::put('prices/history/{history}', [PriceController::class, 'historyUpdate'])->name('prices.history.update');
        Route::delete('prices/history/{history}', [PriceController::class, 'historyDestroy'])->name('prices.history.destroy');

        Route::resource('prices', PriceController::class)->except(['show']);

        Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
        Route::post('messages/{message}/read', [MessageController::class, 'markRead'])->name('messages.read');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    });
});
