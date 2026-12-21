<?php

use App\Http\Controllers\AktualController;
use App\Http\Controllers\GeocodeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PerhitunganController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'indexLandingpage']);

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::get('/register', [LoginController::class, 'registerIndex']);

Route::post('/register', [LoginController::class, 'store']);

Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'destroy']);

Route::get('/home', [HomeController::class, 'index'])->middleware('auth');

Route::get('/data-aktual', [AktualController::class, 'index'])->middleware('auth')->middleware('auth');
Route::get('/import-aktual', [AktualController::class, 'indexImport']);

Route::post('/tambah-aktual', [AktualController::class, 'store']);

Route::get('/geocode', [GeocodeController::class, 'search'])->middleware('auth');
Route::delete('/hapus-altual/{id}', [AktualController::class, 'destroy']);

Route::post('/import-excel', [AktualController::class, 'excelImport']);

Route::get('/perhitungan', [PerhitunganController::class, 'index'])->middleware('auth');

Route::post('/perhitungan', [PerhitunganController::class, 'store'])->middleware('auth');

Route::get('/getMap', [PerhitunganController::class, 'getMapData']);

Route::delete('/hapus-perhitungan', [PerhitunganController::class, 'destroy'])->middleware('auth');

Route::get('/getPerhitungan', [PerhitunganController::class, 'getPerhitungan']);
