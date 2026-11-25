
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;

Route::apiResource('user', UserController::class);
Route::apiResource('barang', BarangController::class);
