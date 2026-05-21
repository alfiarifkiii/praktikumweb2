<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MobilController;

Route::get('/', function () {
    return redirect('/mobil');
});

Route::get('/mobil', [MobilController::class, 'index'])->name('mobil');

Route::get('/mobil/create', [MobilController::class, 'create'])->name('mobil.create');

Route::post('/mobil/store', [MobilController::class, 'store'])->name('mobil.store');

Route::get('/mobil/edit/{id}', [MobilController::class, 'edit'])->name('mobil.edit');

Route::put('/mobil/update/{id}', [MobilController::class, 'update'])->name('mobil.update');

Route::delete('/mobil/delete/{id}', [MobilController::class, 'destroy'])->name('mobil.delete');