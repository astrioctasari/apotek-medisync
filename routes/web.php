<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — MediSync Apotek
|--------------------------------------------------------------------------
|
| Semua halaman di sini murni Blade view. Data (obat, transaksi, resep,
| dll) diambil oleh JavaScript di browser lewat REST API di routes/api.php.
|
*/

// Landing / toko untuk customer
Route::get('/', function () {
    return view('shop');
});

Route::get('/shop', function () {
    return view('shop');
});

// Panel admin (login & seluruh CRUD dilakukan lewat /api/admin/*)
Route::get('/admin', function () {
    return view('admin');
});
