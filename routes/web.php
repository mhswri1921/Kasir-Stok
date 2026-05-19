<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    // KATEGORI (CRUD)
    Route::resource('kat', KategoriController::class);

    // PRODUK (CRUD) ✅ INI YANG KAMU LUPA TADI
    Route::resource('pro', ProdukController::class);

});

/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/user', [UserController::class, 'index'])
        ->name('user.dashboard');

});

Route::get('/produk-export-excel', [ProdukController::class, 'exportExcel'])
    ->name('pro.export.excel');

Route::post('/produk-import-excel', [ProdukController::class, 'importExcel'])
    ->name('pro.import.excel');

Route::get('/produk-export-pdf', [ProdukController::class, 'exportPdf'])
    ->name('pro.export.pdf');
    
require __DIR__.'/auth.php';