<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BasvuruController;

Route::get('/', [BasvuruController::class, 'form'])->name('basvuru.form');
Route::post('/', [BasvuruController::class, 'store'])->name('basvuru.gonder');
