<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ReportController;

Route::group([
  'prefix' => 'auth'
], function () {
  Route::post('register', [AuthController::class, 'register']);
  Route::post('login', [AuthController::class, 'login']);
  Route::group([
    'middleware' => 'auth:api'
  ], function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::get('me', [AuthController::class, 'me']);
    Route::get('list-user', [AuthController::class, 'listUser']);
    Route::post('update-users/{id}', [AuthController::class, 'resetPassword']);
    Route::post('update-pw/{id}', [AuthController::class, 'updatePw']);
    Route::delete('delete-user/{id}', [AuthController::class, 'deleteUser']);
    Route::post('delete-users', [AuthController::class, 'deleteUsers']);

    Route::post('ganti-password', [AuthController::class, 'ubahPassword']);

    Route::get('active-token/{id}', [AuthController::class, 'getActiveToken']);
  });
});


Route::group([
  'prefix' => 'kategori'
], function () {
  // Route::group([
  //     'middleware' => ['auth:api', 'signature']
  // ], function () {
  Route::get('/list', [ProductController::class, 'listKategori']);
  Route::post('/add', [ProductController::class, 'addKategori']);
  Route::post('/update/{id}', [ProductController::class, 'updateKategori']);
  Route::delete('/delete/{id}', [ProductController::class, 'deleteKategori']);
  // });
});

Route::group([
  'prefix' => 'produk'
], function () {
  // Route::group([
  //     'middleware' => ['auth:api', 'signature']
  // ], function () {
  Route::get('/list', [ProductController::class, 'listProduk']);
  Route::post('/add', [ProductController::class, 'addProduk']);
  Route::post('/update/{id}', [ProductController::class, 'updateProduk']);
  Route::delete('/delete/{id}', [ProductController::class, 'deleteProduk']);
  // });
});

Route::group([
  'prefix' => 'bahan-baku'
], function () {
  // Route::group([
  //     'middleware' => ['auth:api', 'signature']
  // ], function () {
  Route::get('/list', [ResepController::class, 'listBahanBaku']);
  Route::post('/add', [ResepController::class, 'addBahanBaku']);
  Route::post('/update/{id}', [ResepController::class, 'updateBahanBaku']);
  Route::delete('/delete/{id}', [ResepController::class, 'deleteBahanBaku']);
  // });
});


Route::prefix('resep')->group(function () {
    Route::get('/list', [ResepController::class, 'listResep']);
    Route::post('/add', [ResepController::class, 'addResep']);
    Route::post('/update/{id}', [ResepController::class, 'updateResep']);
    Route::delete('/delete/{id}', [ResepController::class, 'deleteResep']);
});



Route::prefix('penjualan')->group(function () {
    Route::get('/list', [PenjualanController::class, 'listPenjualan']);
    Route::post('/add', [PenjualanController::class, 'addPenjualan']);
    Route::post('/update/{id}', [PenjualanController::class, 'updatePenjualan']);
    Route::delete('/delete/{id}', [PenjualanController::class, 'deletePenjualan']);
});
Route::prefix('target-penjualan')->group(function () {
    Route::get('/list', [PenjualanController::class, 'listTargetPenjualan']);
    Route::post('/add', [PenjualanController::class, 'addTargetPenjualan']);
    Route::post('/update/{id}', [PenjualanController::class, 'updateTargetPenjualan']);
    Route::delete('/delete/{id}', [PenjualanController::class, 'deleteTargetPenjualan']);
});
Route::prefix('invoice')->group(function () {
    Route::get('/list', [PenjualanController::class, 'listInvoices']);
    Route::post('/add', [PenjualanController::class, 'addInvoice']);
    Route::post('/update/{id}', [PenjualanController::class, 'updateInvoice']);
    Route::delete('/delete/{id}', [PenjualanController::class, 'deleteInvoice']);
});

// routes/api.php
Route::prefix('report')->group(function () {
    Route::get('/harian', [ReportController::class, 'laporanHarian']);
    Route::get('/per-produk', [ReportController::class, 'laporanPerProduk']);
    Route::get('/per-kategori', [ReportController::class, 'laporanPerKategori']);
    Route::get('/dashboard', [ReportController::class, 'dashboardRingkasan']);
    Route::get('/target-vs-realisasi', [ReportController::class, 'targetVsRealisasi']);
});