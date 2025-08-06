<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    return redirect()->route('buku.index');
});

Route::resource('kategori', KategoriController::class);
Route::resource('penerbit', PenerbitController::class);
Route::resource('buku', BukuController::class);

//Route untuk login dan logout
Route::get('/login',[AuthManualController::class,'index'])->name('login');
Route::post('/login',[AuthManualController::class,'loginProses'])->name('loginProses');
Route::post('/logout',[AuthManualController::class,'logout'])->name('logout');