<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\KartuStockController;
use App\Http\Controllers\PajakController;

Route::get('/', function () {
    return view('welcome');
});

