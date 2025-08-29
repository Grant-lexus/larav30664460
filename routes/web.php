<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\operacionesController;

use App\Http\Controllers\operacionController;

use App\Http\Controllers\CategoryController;
Route::get("/", function () {
    return view('welcome');
});


Route::get('/cuadratica/{a}/{b}/{c}', [OperacionesController::class, 'cuadratica']);


Route::get('suma/{a}/{b}', [OperacionController::class, 'suma']);

Route::get('frmcuadratica', [OperacionesController::class, 'frmcuadratica']);
Route::post('cuadratica', [OperacionesController::class, 'cuadratica'])->name('cudratica.calcular');

Route::get('categories',[CategoryController::class,'index'])->name('categories.index');
Route::get('category/create',[CategoryController::class,'create'])->name('categories.create');
Route::post('category/store',[CategoryController::class,'store'])->name('categories.store');
