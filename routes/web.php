<?php

use App\Http\Controllers\UrunlerController;
use Illuminate\Support\Facades\Route;



Route::get('/',[UrunlerController::class,'anaSayfaFunction'])->name('anaSayfaName');

Route::get('/ceptelefonu',[UrunlerController::class,'ceptelefonufunction'])->name('cepTelefonuName');
Route::get('/notebook',[UrunlerController::class,'notebookfunction'])->name('notebookName');
Route::get('/masaustu',[UrunlerController::class,'masaustufunction'])->name('masaustuName');

