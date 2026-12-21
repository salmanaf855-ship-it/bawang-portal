<?php

use App\Http\Controllers\PublicController;
use App\Models\Education;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::view('/tentang-kami', 'pages.about')->name('about');
Route::get('/produk', [PublicController::class, 'products'])->name('products');
Route::get('/harga', [PublicController::class, 'prices'])->name('prices');
Route::view('/kemitraan', 'pages.partnership')->name('partnership');
Route::view('/edukasi', 'pages.education')->name('education');

Route::get('/kontak', [PublicController::class, 'contact'])->name('contact');
Route::post('/kontak', [PublicController::class, 'submitContact'])->name('contact.submit');

// Detail edukasi benih — 7 varietas EXISTING
Route::prefix('edukasi/varietas')->name('education.variety.')->group(function () {
    Route::view('/tajuk', 'pages.education.tajuk')->name('tajuk');
    Route::view('/bima-brebes', 'pages.education.bima-brebes')->name('bima-brebes');
    Route::view('/bauji', 'pages.education.bauji')->name('bauji');
    Route::view('/batu-ijo', 'pages.education.batu-ijo')->name('batu-ijo');
    Route::view('/trisula', 'pages.education.trisula')->name('trisula');
    Route::view('/pancasona', 'pages.education.pancasona')->name('pancasona');
    Route::view('/maja-cipanas', 'pages.education.maja-cipanas')->name('maja-cipanas');
});
