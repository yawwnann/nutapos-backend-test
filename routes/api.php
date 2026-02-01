<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\KartuStockController;
use App\Http\Controllers\PajakController;
use App\Http\Controllers\DiskonBertingkatController;
use App\Http\Controllers\MarkupRestoController;

Route::get('/mutasi-saldo', [MutasiController::class, 'hitungSaldo']);
Route::get('/kartu-stock', [KartuStockController::class, 'hitungStok']);
Route::post('/hitung-pajak', [PajakController::class, 'hitungPajak']);
Route::post('/hitung-diskon', [DiskonBertingkatController::class, 'hitungDiskon']);
Route::post('/hitung-share-ojol', [MarkupRestoController::class, 'hitungShareOjol']);