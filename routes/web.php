<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// routes/web.php
use App\Http\Controllers\SuratController;

Route::get('/', [SuratController::class, 'index'])->name('surat.index');
Route::get('/surat/upload', [SuratController::class, 'create'])->name('surat.create');
Route::post('/surat', [SuratController::class, 'store'])->name('surat.store');
Route::get('/surat/{surat}', [SuratController::class, 'show'])->name('surat.show');