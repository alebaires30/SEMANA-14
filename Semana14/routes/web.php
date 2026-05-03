<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MiController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/inicio',[MiController::class,'index']);
Route::get('/sorbetes', [MiController::class, 'catalogo2']);
Route::get('/cereal/{id}',[MiController::class,'ver']);

