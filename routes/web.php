<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Backend\BeasiswaController;
use App\Http\Controllers\Backend\DashboardController;

use App\Http\Controllers\Backend\KriteriaController;
use App\Http\Controllers\Backend\MahasiswaController;
use App\Http\Controllers\Backend\PerhitunganBeasiswaController;

use App\Http\Controllers\Backend\SubkriteriaController;
use App\Http\Controllers\Backend\TahunAjaranController;
use App\Http\Controllers\Backend\UserController;

use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});
Route::get('/', [AuthController::class, 'index'])->middleware('guest');

Route::get('/login', [AuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.store')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kriteria', KriteriaController::class);
    Route::post('/kriteria/calculateBWM', [KriteriaController::class, 'calculateBWM'])->name('kriteria.calculateBWM');
    Route::resource('subkriteria', SubkriteriaController::class);
    Route::resource('tahun-ajaran', TahunAjaranController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('beasiswa', BeasiswaController::class);
    Route::get('/perhitungan', [PerhitunganBeasiswaController::class, 'index'])->name('perhitungan.index');
    Route::get('/perhitungan/{id}', [PerhitunganBeasiswaController::class, 'show'])->name('perhitungan.show');
    Route::get('/perhitungan/{id}/print', [PerhitunganBeasiswaController::class, 'print'])->name('perhitungan.print');
    Route::resource('user', UserController::class);
});
