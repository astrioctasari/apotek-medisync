<?php

use App\Http\Controllers\API\AdminCustomerController;
use App\Http\Controllers\API\AdminSupportControllers;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\DistributorController;
use App\Http\Controllers\API\EdukasiController;
use App\Http\Controllers\API\KategoriController;
use App\Http\Controllers\API\KeranjangController;
use App\Http\Controllers\API\ObatController;
use App\Http\Controllers\API\PembelianObatController;
use App\Http\Controllers\API\ResepController;
use App\Http\Controllers\API\TransaksiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — MediSync Apotek
|--------------------------------------------------------------------------
|
| Public  : tidak butuh token
| Customer: butuh token customer (sanctum)
| Admin   : butuh token admin (sanctum) + middleware AdminOnly
|
*/

// ===========================
// PUBLIC ROUTES
// ===========================
Route::prefix('customer')->group(function () {
    Route::post('register', [AuthController::class, 'customerRegister']);
    Route::post('login',    [AuthController::class, 'customerLogin']);
});

Route::post('admin/login', [AuthController::class, 'adminLogin']);

// Produk & Edukasi boleh dilihat publik
Route::get('obat',              [ObatController::class, 'index']);
Route::get('obat/{id}',         [ObatController::class, 'show']);
Route::get('obat/{id}/foto',    [ObatController::class, 'foto']);
Route::get('kategori',          [KategoriController::class, 'index']);
Route::get('edukasi',           [EdukasiController::class, 'index']);
Route::get('edukasi/{id}',      [EdukasiController::class, 'show']);


// ===========================
// CUSTOMER ROUTES (auth required)
// ===========================
Route::middleware(['auth:sanctum'])->group(function () {

    // Auth
    Route::post('customer/logout',           [AuthController::class, 'customerLogout']);
    Route::get('customer/profile',           [AuthController::class, 'customerProfile']);
    Route::put('customer/profile',           [AuthController::class, 'customerUpdateProfile']);

    // Keranjang
    Route::get('keranjang',                  [KeranjangController::class, 'index']);
    Route::post('keranjang',                 [KeranjangController::class, 'store']);
    Route::put('keranjang/{id}',             [KeranjangController::class, 'update']);
    Route::delete('keranjang',               [KeranjangController::class, 'clear']);
    Route::delete('keranjang/{id}',          [KeranjangController::class, 'destroy']);

    // Transaksi
    Route::get('transaksi',                  [TransaksiController::class, 'index']);
    Route::get('transaksi/{id}',             [TransaksiController::class, 'show']);
    Route::post('transaksi/checkout',        [TransaksiController::class, 'checkout']);

    // Resep
    Route::get('resep',                      [ResepController::class, 'index']);
    Route::post('resep',                     [ResepController::class, 'store']);
    Route::get('resep/{id}/foto',            [ResepController::class, 'foto']);
});


// ===========================
// ADMIN ROUTES
// ===========================
Route::middleware(['auth:sanctum', 'admin.only'])->prefix('admin')->group(function () {

    // Auth
    Route::post('logout',                    [AuthController::class, 'adminLogout']);

    // Dashboard statistik
    Route::get('statistik',                  [TransaksiController::class, 'statistik']);

    // Obat
    Route::post('obat',                      [ObatController::class, 'store']);
    Route::put('obat/{id}',                  [ObatController::class, 'update']);
    Route::delete('obat/{id}',               [ObatController::class, 'destroy']);
    Route::get('obat/stok-menipis',          [ObatController::class, 'stokMenipis']);
    Route::get('obat/{id}/foto',             [ObatController::class, 'foto']);

    // Kategori
    Route::post('kategori',                  [KategoriController::class, 'store']);
    Route::put('kategori/{id}',              [KategoriController::class, 'update']);
    Route::delete('kategori/{id}',           [KategoriController::class, 'destroy']);

    // Distributor
    Route::get('distributor',                [DistributorController::class, 'index']);
    Route::post('distributor',               [DistributorController::class, 'store']);
    Route::put('distributor/{id}',           [DistributorController::class, 'update']);
    Route::delete('distributor/{id}',        [DistributorController::class, 'destroy']);

    // Pembelian obat (stock-in)
    Route::get('pembelian',                  [PembelianObatController::class, 'index']);
    Route::post('pembelian',                 [PembelianObatController::class, 'store']);

    // Transaksi
    Route::get('transaksi',                  [TransaksiController::class, 'adminIndex']);
    Route::put('transaksi/{id}',             [TransaksiController::class, 'adminUpdate']);

    // Resep
    Route::get('resep',                      [ResepController::class, 'adminIndex']);
    Route::get('resep/{id}/foto',            [ResepController::class, 'adminFoto']);
    Route::post('resep/{id}/verifikasi',     [ResepController::class, 'verifikasi']);

    // Edukasi
    Route::post('edukasi',                   [EdukasiController::class, 'store']);
    Route::put('edukasi/{id}',               [EdukasiController::class, 'update']);
    Route::delete('edukasi/{id}',            [EdukasiController::class, 'destroy']);

    // Customer management
    Route::get('customer',                   [AdminCustomerController::class, 'index']);
    Route::get('customer/{email}',           [AdminCustomerController::class, 'show']);
});
